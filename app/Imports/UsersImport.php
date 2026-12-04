<?php

namespace App\Imports;

use App\Models\HakAkses;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;

class UsersImport implements SkipsEmptyRows, ToCollection
{
    private int $createdCount = 0;

    /**
     * @var array<int, array{row: int, nama: string, email: string, reason: string}>
     */
    private array $failures = [];

    /**
     * Process imported rows, validate per row, and insert valid accounts inside a DB transaction.
     */
    public function collection(Collection $collection): void
    {
        if ($collection->isEmpty()) {
            return;
        }

        $rows = $collection->values();
        $firstRow = collect($rows->first())->map(fn ($v) => strtolower(trim((string) ($v ?? ''))))->values();

        $hasHeader = $firstRow->contains(fn ($v) => in_array($v, ['nama', 'nama_lengkap', 'name', 'username', 'email'], true));

        $colMap = ['nama' => 0, 'email' => 1, 'password' => 2];
        $startIndex = 0;

        if ($hasHeader) {
            $startIndex = 1;
            foreach ($firstRow as $idx => $header) {
                if (in_array($header, ['nama', 'nama_lengkap', 'name', 'username'], true)) {
                    $colMap['nama'] = (int) $idx;
                } elseif (in_array($header, ['email', 'e-mail', 'alamat_email'], true)) {
                    $colMap['email'] = (int) $idx;
                } elseif (in_array($header, ['password', 'pass', 'kata_sandi'], true)) {
                    $colMap['password'] = (int) $idx;
                }
            }
        }

        $existingEmails = User::query()
            ->pluck('email')
            ->map(fn ($email) => mb_strtolower(trim((string) $email)))
            ->flip()
            ->all();

        $existingUsernames = User::query()
            ->pluck('username')
            ->map(fn ($username) => mb_strtolower(trim((string) $username)))
            ->flip()
            ->all();

        $validRows = [];

        for ($i = $startIndex; $i < $rows->count(); $i++) {
            $row = collect($rows->get($i))->values();
            $excelRowNumber = $i + 1;

            $nama = trim((string) ($row->get($colMap['nama']) ?? ''));
            $email = mb_strtolower(trim((string) ($row->get($colMap['email']) ?? '')));
            $password = trim((string) ($row->get($colMap['password']) ?? ''));

            if ($nama === '' && $email === '' && $password === '') {
                continue;
            }

            $errors = [];

            if ($nama === '') {
                $errors[] = 'Kolom nama kosong';
            } elseif (mb_strlen($nama) > 100) {
                $errors[] = 'Nama maksimal 100 karakter';
            } elseif (isset($existingUsernames[mb_strtolower($nama)])) {
                $errors[] = 'Nama/username sudah terdaftar';
            }

            if ($email === '') {
                $errors[] = 'Kolom email kosong';
            } elseif (mb_strlen($email) > 150) {
                $errors[] = 'Email maksimal 150 karakter';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Format email tidak valid';
            } elseif (isset($existingEmails[$email])) {
                $errors[] = 'Email sudah terdaftar/duplikat';
            }

            if ($password === '') {
                $errors[] = 'Kolom password kosong';
            }

            if (!empty($errors)) {
                $this->failures[] = [
                    'row' => $excelRowNumber,
                    'nama' => $nama !== '' ? $nama : '-',
                    'email' => $email !== '' ? $email : '-',
                    'reason' => implode('; ', $errors),
                ];

                continue;
            }

            $existingEmails[$email] = true;
            $existingUsernames[mb_strtolower($nama)] = true;

            $validRows[] = [
                'nama' => $nama,
                'email' => $email,
                'password' => $password,
            ];
        }

        if (empty($validRows)) {
            return;
        }

        DB::transaction(function () use ($validRows): void {
            $petugasRole = HakAkses::query()
                ->whereRaw('LOWER(nama_hak) = ?', ['petugas'])
                ->first();

            if (!$petugasRole) {
                $petugasRole = HakAkses::create(['nama_hak' => 'petugas']);
            }

            foreach ($validRows as $item) {
                User::create([
                    'id_hak' => $petugasRole->id_hak,
                    'username' => $item['nama'],
                    'email' => $item['email'],
                    'password' => Hash::make($item['password']),
                ]);
            }
        });

        $this->createdCount = count($validRows);
    }

    public function getCreatedCount(): int
    {
        return $this->createdCount;
    }

    /**
     * @return array<int, array{row: int, nama: string, email: string, reason: string}>
     */
    public function getFailures(): array
    {
        return $this->failures;
    }
}
