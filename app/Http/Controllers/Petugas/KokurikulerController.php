<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class KokurikulerController extends Controller
{
    private function resolveKehadiranTable(): ?string
    {
        return collect(['kehadiran_kokurikuler', 'rekap_kehadiran', 'absensi_kokurikuler', 'kebersihan_kokurikuler'])
            ->first(fn ($t) => Schema::hasTable($t));
    }

    private function resolvePk(string $table): ?string
    {
        foreach (['id_kehadiran', 'id_rekap', 'id_kokurikuler', 'id_absensi', 'id'] as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }

        foreach (Schema::getColumnListing($table) as $col) {
            if (str_starts_with($col, 'id_')) {
                return $col;
            }
        }

        return Schema::getColumnListing($table)[0] ?? null;
    }

    private function extractRowId(object $row, ?string $pk): ?string
    {
        if ($pk && isset($row->{$pk}) && $row->{$pk} !== '') {
            return (string) $row->{$pk};
        }

        foreach (get_object_vars($row) as $key => $val) {
            if ($key === 'id' || str_starts_with((string) $key, 'id_')) {
                if ($val !== null && $val !== '') {
                    return (string) $val;
                }
            }
        }

        return null;
    }

    private function resolveSiswaTableAndCols(): array
    {
        foreach (['siswa', 'murid', 'peserta_didik'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                $pk = collect(['id_siswa', 'id_murid', 'id'])->first(fn ($c) => Schema::hasColumn($tbl, $c));
                $nameCol = collect(['nama_siswa', 'nama_murid', 'nama', 'full_name'])->first(fn ($c) => Schema::hasColumn($tbl, $c));
                if ($pk) {
                    return [$tbl, $pk, $nameCol];
                }
            }
        }

        return [null, null, null];
    }

    private function resolveDefaultRombelId(): int
    {
        if (Schema::hasTable('rombel')) {
            $pk = collect(['id_rombel', 'id'])->first(fn ($c) => Schema::hasColumn('rombel', $c));
            if ($pk) {
                $val = DB::table('rombel')->orderBy($pk, 'asc')->value($pk);
                if (!empty($val)) {
                    return (int) $val;
                }
            }
        }

        return 1;
    }

    private function buildSiswaRequiredData(string $tbl, string $pk, string $nameCol, string $cleanName, int $attempt = 0): array
    {
        $suffix = (string) random_int(100000, 999999) . ($attempt > 0 ? (string) $attempt : '');
        $data = [$nameCol => $cleanName];

        $columns = DB::select("SHOW COLUMNS FROM `{$tbl}`");
        foreach ($columns as $col) {
            $field = $col->Field;
            if ($field === $pk || $field === $nameCol || array_key_exists($field, $data)) {
                continue;
            }

            $isNullable = strtoupper((string) $col->Null) === 'YES';
            $hasDefault = $col->Default !== null || str_contains(strtolower((string) $col->Extra), 'auto_increment');
            if ($isNullable || $hasDefault) {
                continue;
            }

            $type = strtolower((string) $col->Type);
            if ($field === 'id_rombel') {
                $data[$field] = $this->resolveDefaultRombelId();
            } elseif (str_contains($field, 'nisn')) {
                $data[$field] = substr($suffix, 0, 10);
            } elseif (str_contains($field, 'nis')) {
                $data[$field] = substr($suffix, 0, 12);
            } elseif (str_contains($field, 'jk') || str_contains($field, 'jenis_kelamin') || str_contains($field, 'gender')) {
                $data[$field] = 'L';
            } elseif (str_contains($field, 'hp') || str_contains($field, 'telp') || str_contains($field, 'wa')) {
                $data[$field] = '08' . $suffix;
            } elseif (str_contains($field, 'email')) {
                $data[$field] = 'murid' . $suffix . '@example.test';
            } elseif (str_contains($type, 'int') || str_contains($type, 'decimal') || str_contains($type, 'float') || str_contains($type, 'double')) {
                $data[$field] = 1;
            } elseif (str_contains($type, 'date') && !str_contains($type, 'time')) {
                $data[$field] = now()->toDateString();
            } elseif (str_contains($type, 'datetime') || str_contains($type, 'timestamp')) {
                $data[$field] = now();
            } else {
                $data[$field] = Str::limit($cleanName !== '' ? $cleanName : '-', 50, '');
            }
        }

        if (Schema::hasColumn($tbl, 'created_at')) {
            $data['created_at'] = now();
        }
        if (Schema::hasColumn($tbl, 'updated_at')) {
            $data['updated_at'] = now();
        }

        return $data;
    }

    private function resolveSiswaIdForName(string $namaInput): int
    {
        [$tbl, $pk, $nameCol] = $this->resolveSiswaTableAndCols();
        $cleanName = trim($namaInput);

        if (!$tbl || !$pk) {
            return 1;
        }

        if ($nameCol && $cleanName !== '') {
            $existingId = DB::table($tbl)
                ->whereRaw('LOWER(' . $nameCol . ') = ?', [mb_strtolower($cleanName)])
                ->value($pk);

            if (!empty($existingId)) {
                return (int) $existingId;
            }

            for ($attempt = 0; $attempt < 3; $attempt++) {
                try {
                    $newId = DB::table($tbl)->insertGetId(
                        $this->buildSiswaRequiredData($tbl, $pk, $nameCol, $cleanName, $attempt)
                    );
                    if (!empty($newId)) {
                        return (int) $newId;
                    }
                } catch (\Throwable $e) {
                    // Coba ulang dengan suffix berbeda jika ada constraint unik
                }
            }

            $nonReaId = DB::table($tbl)
                ->whereRaw('LOWER(' . $nameCol . ') != ?', ['rea'])
                ->orderBy($pk, 'desc')
                ->value($pk);

            $targetId = !empty($nonReaId)
                ? (int) $nonReaId
                : (int) DB::table($tbl)->orderBy($pk, 'desc')->value($pk);

            if ($targetId > 0) {
                $updateData = [$nameCol => $cleanName];
                if (Schema::hasColumn($tbl, 'updated_at')) {
                    $updateData['updated_at'] = now();
                }
                DB::table($tbl)->where($pk, $targetId)->update($updateData);
                return $targetId;
            }
        }

        $firstId = DB::table($tbl)->orderBy($pk, 'asc')->value($pk);
        return !empty($firstId) ? (int) $firstId : 1;
    }

    private function resolveCurrentUserId(): int
    {
        if (auth()->check()) {
            $user = auth()->user();
            $uid = $user->id_user ?? $user->id ?? auth()->id();
            if (!empty($uid)) {
                return (int) $uid;
            }
        }

        if (Schema::hasTable('users')) {
            $pk = collect(['id_user', 'id'])->first(fn ($c) => Schema::hasColumn('users', $c));
            if ($pk) {
                $firstUid = DB::table('users')->orderBy($pk, 'asc')->value($pk);
                if (!empty($firstUid)) {
                    return (int) $firstUid;
                }
            }
        }

        return 1;
    }

    public function index(Request $request)
    {
        $searchKebersihan = trim((string) $request->input('search_kebersihan', $request->input('search', '')));
        $searchJagaPiket = trim((string) $request->input('search_jaga_piket', $request->input('search', '')));
        $tanggalFilter = $request->filled('tanggal') ? trim((string) $request->input('tanggal')) : '';

        $table = $this->resolveKehadiranTable();
        $pk = $table ? $this->resolvePk($table) : null;
        [$siswaTbl, $siswaPk, $siswaNameCol] = $this->resolveSiswaTableAndCols();

        $siswaMap = collect();
        if ($siswaTbl && $siswaPk && $siswaNameCol) {
            $siswaMap = DB::table($siswaTbl)->pluck($siswaNameCol, $siswaPk);
        }

        $kehadiranList = collect();
        if ($table) {
            $query = DB::table($table);
            if ($pk) {
                $query->orderBy($pk, 'desc');
            }

            $kehadiranList = $query->get()
                ->unique(fn ($row) => $this->extractRowId($row, $pk) ?? md5(json_encode($row)))
                ->values()
                ->map(function ($row) use ($pk, $siswaMap) {
                    $idVal = $this->extractRowId($row, $pk);

                    $namaDirect = trim((string) (
                        $row->nama_petugas
                        ?? $row->nama_murid
                        ?? $row->nama_siswa
                        ?? $row->nama
                        ?? $row->petugas
                        ?? ''
                    ));

                    $siswaName = (!empty($row->id_siswa) && $siswaMap->has($row->id_siswa))
                        ? trim((string) $siswaMap->get($row->id_siswa))
                        : '';

                    $namaVal = $namaDirect !== '' ? $namaDirect : $siswaName;

                    return (object) [
                        'id' => $idVal,
                        'tanggal' => $row->tanggal ?? $row->tgl ?? now()->toDateString(),
                        'nama_petugas' => $namaVal,
                        'id_rombel' => $row->id_rombel ?? null,
                        'id_siswa' => $row->id_siswa ?? null,
                        'kegiatan' => $row->kegiatan ?? $row->jenis_kegiatan ?? $row->keterangan ?? 'Kebersihan',
                        'status' => $row->status ?? 'Hadir',
                        'konfirmasi' => $row->konfirmasi ?? 'Menunggu',
                    ];
                });
        }

        // Pisahkan data Kebersihan dan Jaga Piket secara tegas
        $kebersihanList = $kehadiranList->filter(
            fn ($item) => !str_contains(strtolower((string) $item->kegiatan), 'piket')
        )->values();

        $jagaPiketList = $kehadiranList->filter(
            fn ($item) => str_contains(strtolower((string) $item->kegiatan), 'piket')
        )->values();

        $kebersihanList = $this->filterKokurikulerList($kebersihanList, $tanggalFilter, $searchKebersihan);
        $jagaPiketList = $this->filterKokurikulerList($jagaPiketList, $tanggalFilter, $searchJagaPiket);

        $rombelList = Schema::hasTable('rombel')
            ? DB::table('rombel')->orderBy('nama_rombel', 'asc')->get()
            : collect();

        return view('petugas.kokurikuler.index', compact(
            'kehadiranList',
            'kebersihanList',
            'jagaPiketList',
            'rombelList',
            'searchKebersihan',
            'searchJagaPiket'
        ));
    }

    private function filterKokurikulerList(\Illuminate\Support\Collection $list, string $tanggalFilter, string $search): \Illuminate\Support\Collection
    {
        if ($tanggalFilter !== '') {
            $list = $list->filter(function ($item) use ($tanggalFilter) {
                return substr((string) ($item->tanggal ?? ''), 0, 10) === $tanggalFilter;
            })->values();
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $list = $list->filter(function ($item) use ($needle) {
                $tglFormatted = '';
                try {
                    $tglFormatted = \Carbon\Carbon::parse($item->tanggal)->format('d/m/y');
                } catch (\Throwable $e) {
                }

                $haystack = mb_strtolower(implode(' ', [
                    $item->nama_petugas ?? '',
                    $item->kegiatan ?? '',
                    $item->status ?? '',
                    $item->tanggal ?? '',
                    $tglFormatted,
                ]));

                return str_contains($haystack, $needle);
            })->values();
        }

        return $list;
    }

    private function buildPayload(Request $request, string $table, bool $isCreate): array
    {
        $namaMurid = trim((string) (
            $request->input('nama_petugas')
            ?? $request->input('nama_murid')
            ?? $request->input('nama')
            ?? ''
        ));
        $payload = [];

        if (Schema::hasColumn($table, 'tanggal')) {
            $payload['tanggal'] = $request->input('tanggal');
        } elseif (Schema::hasColumn($table, 'tgl')) {
            $payload['tgl'] = $request->input('tanggal');
        }

        foreach (['nama_petugas', 'nama_murid', 'nama_siswa', 'nama', 'petugas'] as $col) {
            if (Schema::hasColumn($table, $col)) {
                $payload[$col] = $namaMurid;
            }
        }

        if (Schema::hasColumn($table, 'kegiatan')) {
            $payload['kegiatan'] = $request->input('kegiatan') ?: 'Kebersihan';
        } elseif (Schema::hasColumn($table, 'jenis_kegiatan')) {
            $payload['jenis_kegiatan'] = $request->input('kegiatan') ?: 'Kebersihan';
        }

        if (Schema::hasColumn($table, 'status') && $request->filled('status')) {
            $payload['status'] = $request->input('status');
        }

        if (Schema::hasColumn($table, 'id_siswa')) {
            $payload['id_siswa'] = $this->resolveSiswaIdForName($namaMurid);
        }

        if ($isCreate && Schema::hasColumn($table, 'id_rombel')) {
            $userRombel = auth()->user()->id_rombel ?? null;
            $payload['id_rombel'] = $request->filled('id_rombel')
                ? (int) $request->input('id_rombel')
                : (!empty($userRombel) ? (int) $userRombel : $this->resolveDefaultRombelId());
        }

        $actorId = $this->resolveCurrentUserId();

        if ($isCreate && Schema::hasColumn($table, 'created_by')) {
            $payload['created_by'] = $actorId;
        }

        if (Schema::hasColumn($table, 'updated_by')) {
            $payload['updated_by'] = $actorId;
        }

        if ($isCreate && Schema::hasColumn($table, 'id_user')) {
            $payload['id_user'] = $actorId;
        }

        if ($isCreate && Schema::hasColumn($table, 'created_at')) {
            $payload['created_at'] = now();
        }

        if (Schema::hasColumn($table, 'updated_at')) {
            $payload['updated_at'] = now();
        }

        return $payload;
    }

    public function storeKebersihan(Request $request)
    {
        $request->validate([
            'tanggal'      => ['required', 'date'],
            'nama_petugas' => ['required', 'string', 'max:255'],
            'id_rombel'    => ['nullable'],
            'kegiatan'     => ['nullable', 'string', 'max:255'],
            'status'       => ['nullable', 'string', 'max:50'],
        ]);

        $table = $this->resolveKehadiranTable();
        if (!$table) {
            return back()->with('error', 'Tabel kokurikuler tidak ditemukan.');
        }

        $payload = $this->buildPayload($request, $table, true);

        // Cegah duplikasi data yang sama persis jika form tersubmit 2x dalam waktu bersamaan
        $duplicateQuery = DB::table($table);
        if (isset($payload['tanggal'])) {
            $duplicateQuery->where('tanggal', $payload['tanggal']);
        }
        if (isset($payload['nama_petugas'])) {
            $duplicateQuery->where('nama_petugas', $payload['nama_petugas']);
        } elseif (isset($payload['nama_murid'])) {
            $duplicateQuery->where('nama_murid', $payload['nama_murid']);
        }
        if (isset($payload['kegiatan'])) {
            $duplicateQuery->where('kegiatan', $payload['kegiatan']);
        }
        if (Schema::hasColumn($table, 'created_at')) {
            $duplicateQuery->where('created_at', '>=', now()->subSeconds(5));
        }

        if (!$duplicateQuery->exists()) {
            DB::table($table)->insert($payload);
        }

        return redirect()->route('petugas.kehadiran.index')->with('success', 'Data petugas kokurikuler berhasil ditambahkan.');
    }

    public function updateKebersihan(Request $request, $id)
    {
        $request->validate([
            'tanggal'      => ['required', 'date'],
            'nama_petugas' => ['required', 'string', 'max:255'],
            'id_rombel'    => ['nullable'],
            'kegiatan'     => ['nullable', 'string', 'max:255'],
            'status'       => ['nullable', 'string', 'max:50'],
        ]);

        $table = $this->resolveKehadiranTable();
        $pk = $table ? $this->resolvePk($table) : null;
        if (!$table || !$pk) {
            return back()->with('error', 'Data kokurikuler tidak dapat diperbarui.');
        }

        DB::table($table)->where($pk, $id)->update($this->buildPayload($request, $table, false));

        return redirect()->route('petugas.kehadiran.index')->with('success', 'Data petugas kokurikuler berhasil diperbarui.');
    }

    public function destroyKebersihan($id)
    {
        $table = $this->resolveKehadiranTable();
        $pk = $table ? $this->resolvePk($table) : null;
        if ($table && $pk) {
            DB::table($table)->where($pk, $id)->delete();
        }

        return redirect()->route('petugas.kehadiran.index')->with('success', 'Data petugas kokurikuler berhasil dihapus.');
    }

    public function toggleKonfirmasi($id)
    {
        return back();
    }

    public function storeJagaPiket(Request $request)
    {
        if (!$request->filled('kegiatan')) {
            $request->merge(['kegiatan' => 'Jaga Piket']);
        }

        return $this->storeKebersihan($request);
    }

    public function updateJagaPiket(Request $request, $id)
    {
        if (!$request->filled('kegiatan')) {
            $request->merge(['kegiatan' => 'Jaga Piket']);
        }

        return $this->updateKebersihan($request, $id);
    }

    public function destroyJagaPiket($id)
    {
        return $this->destroyKebersihan($id);
    }
}