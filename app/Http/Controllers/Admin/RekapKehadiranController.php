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
        $tanggalFilter = $request->input('tanggal', '');
        $kebersihanList = collect();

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
                    $candidateList = collect(
                        $data['kebersihanList']
                        ?? $data['kehadiranList']
                        ?? $data['data']
                        ?? []
                    );

                    if ($candidateList->isNotEmpty()) {
                        $kebersihanList = $candidateList;
                        break;
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        if ($kebersihanList->isEmpty() && Schema::hasTable('kehadiran')) {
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
            $kebersihanList = collect($query->get());
        }

        if ($tanggalFilter !== '' && $kebersihanList->isNotEmpty()) {
            $kebersihanList = $kebersihanList->filter(function ($row) use ($tanggalFilter) {
                $tgl = substr((string) (data_get($row, 'tanggal') ?? ''), 0, 10);
                return $tgl === $tanggalFilter;
            })->values();
        }

        $kebersihanList = collect($kebersihanList)->map(function ($row, $idx) {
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

        return view('admin.kehadiran.index', compact('kebersihanList', 'tanggalFilter'));
    }
}