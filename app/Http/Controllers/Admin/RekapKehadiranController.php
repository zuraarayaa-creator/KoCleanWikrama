<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RekapKehadiranController extends Controller
{
    public function index(Request $request)
    {
        $tanggalFilter = trim((string) $request->input('tanggal', ''));
        $searchKebersihan = trim((string) $request->input('search_kebersihan', $request->input('search', '')));
        $searchJagaPiket = trim((string) $request->input('search_jaga_piket', $request->input('search', '')));
        $kebersihanList = collect();
        $jagaPiketList = collect();

        $controllerCandidates = [
            \App\Http\Controllers\Petugas\KokurikulerController::class,
            \App\Http\Controllers\Petugas\KehadiranController::class,
            \App\Http\Controllers\KokurikulerController::class,
            \App\Http\Controllers\KehadiranController::class,
        ];

        foreach ($controllerCandidates as $controllerClass) {
            if (!class_exists($controllerClass) || !method_exists($controllerClass, 'index')) {
                continue;
            }

            try {
                $response = app($controllerClass)->index($request);
                if (method_exists($response, 'getData')) {
                    $data = $response->getData();
                    $candidateKebersihan = collect(
                        $data['kebersihanList']
                        ?? $data['kehadiranList']
                        ?? $data['data']
                        ?? []
                    );
                    $candidateJagaPiket = collect($data['jagaPiketList'] ?? []);

                    if ($candidateKebersihan->isNotEmpty() || $candidateJagaPiket->isNotEmpty()) {
                        $kebersihanList = $candidateKebersihan;
                        $jagaPiketList = $candidateJagaPiket;
                        break;
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        if ($kebersihanList->isEmpty() && $jagaPiketList->isEmpty() && Schema::hasTable('kehadiran')) {
            $pk = Schema::hasColumn('kehadiran', 'id_kehadiran')
                ? 'id_kehadiran'
                : (Schema::hasColumn('kehadiran', 'id') ? 'id' : null);

            $query = DB::table('kehadiran');
            if ($tanggalFilter !== '' && Schema::hasColumn('kehadiran', 'tanggal')) {
                $query->whereDate('tanggal', $tanggalFilter);
            }
            if ($pk) {
                $query->orderByDesc($pk);
            }
            $allRows = collect($query->get());
            $kebersihanList = $allRows->filter(
                fn ($row) => !str_contains(strtolower((string) (data_get($row, 'kegiatan') ?? '')), 'piket')
            )->values();
            $jagaPiketList = $allRows->filter(
                fn ($row) => str_contains(strtolower((string) (data_get($row, 'kegiatan') ?? '')), 'piket')
            )->values();
        }

        $kebersihanList = $this->normalizeRows($kebersihanList, $tanggalFilter, $searchKebersihan);
        $jagaPiketList = $this->normalizeRows($jagaPiketList, $tanggalFilter, $searchJagaPiket);

        return view('admin.kehadiran.index', compact(
            'kebersihanList',
            'jagaPiketList',
            'tanggalFilter',
            'searchKebersihan',
            'searchJagaPiket'
        ));
    }

    private function normalizeRows(\Illuminate\Support\Collection $rows, string $tanggalFilter, string $search): \Illuminate\Support\Collection
    {
        if ($tanggalFilter !== '' && $rows->isNotEmpty()) {
            $rows = $rows->filter(function ($row) use ($tanggalFilter) {
                $tgl = substr((string) (data_get($row, 'tanggal') ?? ''), 0, 10);

                return $tgl === $tanggalFilter;
            })->values();
        }

        $normalized = $rows->map(function ($row, $idx) {
            $rawKet = data_get($row, 'keterangan') ?? data_get($row, 'catatan') ?? '';
            $decodedKet = is_string($rawKet) ? json_decode($rawKet, true) : null;
            $jsonArr = (json_last_error() === JSON_ERROR_NONE && is_array($decodedKet)) ? $decodedKet : [];

            $namaMurid = trim((string) (
                data_get($row, 'nama_murid')
                ?? data_get($row, 'nama_petugas')
                ?? data_get($row, 'nama')
                ?? ($jsonArr['nama_murid'] ?? ($jsonArr['nama_petugas'] ?? ($jsonArr['nama'] ?? '-')))
            ));

            $kegiatanRaw =
                data_get($row, 'kegiatan')
                ?? data_get($row, 'nama_kegiatan')
                ?? ($jsonArr['kegiatan'] ?? ($jsonArr['catatan'] ?? ($rawKet !== '' && empty($jsonArr) ? $rawKet : '-')));

            $kegiatanTampil = is_array($kegiatanRaw)
                ? trim(implode("\n", array_filter(array_map('trim', $kegiatanRaw), fn ($v) => $v !== '')))
                : trim((string) $kegiatanRaw);

            $tglRaw = data_get($row, 'tanggal') ?? now()->toDateString();
            try {
                $tglFormat = data_get($row, 'tanggal_format') ?? Carbon::parse($tglRaw)->format('d/m/y');
            } catch (\Throwable $e) {
                $tglFormat = (string) $tglRaw;
            }

            $statusTampil = trim((string) (data_get($row, 'status') ?? 'Hadir'));

            return (object) [
                'id'             => data_get($row, 'id') ?? ($idx + 1),
                'tanggal'        => $tglRaw,
                'tanggal_format' => $tglFormat,
                'nama_petugas'   => $namaMurid !== '' ? $namaMurid : '-',
                'nama_murid'     => $namaMurid !== '' ? $namaMurid : '-',
                'kegiatan'       => $kegiatanTampil !== '' ? $kegiatanTampil : '-',
                'status'         => $statusTampil !== '' ? $statusTampil : 'Hadir',
            ];
        })->values();

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $normalized = $normalized->filter(function ($row) use ($needle) {
                $haystack = mb_strtolower(implode(' ', [
                    $row->nama_murid ?? '',
                    $row->nama_petugas ?? '',
                    $row->kegiatan ?? '',
                    $row->status ?? '',
                    $row->tanggal ?? '',
                    $row->tanggal_format ?? '',
                ]));

                return str_contains($haystack, $needle);
            })->values();
        }

        return $normalized;
    }
}