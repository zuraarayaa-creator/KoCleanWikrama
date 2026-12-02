<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DataSampahController extends Controller
{
    public function index(Request $request)
    {
        // Pastikan kolom minggu_ke tersedia di database
        if (!Schema::hasColumn('data_sampah', 'minggu_ke')) {
            try {
                Schema::table('data_sampah', function ($table) {
                    $table->integer('minggu_ke')->nullable()->after('tanggal');
                });
            } catch (\Throwable $e) {}
        }

        $tanggalFilter = $request->input('tanggal');

        $query = DB::table('data_sampah');
        if (!empty($tanggalFilter)) {
            $query->whereDate('tanggal', $tanggalFilter);
        }

        $rows = $query->orderBy('tanggal', 'asc')->orderBy('id_sampah', 'asc')->get();

        // Siapkan struktur 4 Minggu (Minggu 1 s/d Minggu 4) persis Figma Frame 8
        $mingguan = [
            'minggu 1' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0, 'count' => 0],
            'minggu 2' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0, 'count' => 0],
            'minggu 3' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0, 'count' => 0],
            'minggu 4' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0, 'count' => 0],
        ];

        $totalResidu = 0;
        $totalOrganik = 0;
        $totalAnorganik = 0;

        $rekapSampah = collect();

        foreach ($rows as $index => $row) {
            $residu = (float) ($row->residu_gram ?? $row->residu ?? 0);
            $organik = (float) ($row->organik_gram ?? $row->organik ?? 0);
            $anorganik = (float) ($row->anorganik_gram ?? $row->anorganik ?? 0);

            $totalResidu += $residu;
            $totalOrganik += $organik;
            $totalAnorganik += $anorganik;

            // Tentukan minggu ke- (1 sampai 4)
            $mingguKe = 1;
            if (!empty($row->minggu_ke)) {
                $mingguKe = (int) $row->minggu_ke;
            } elseif (!empty($row->tanggal)) {
                $day = (int) Carbon::parse($row->tanggal)->day;
                $mingguKe = min(4, max(1, (int) ceil($day / 7)));
            } else {
                $mingguKe = min(4, ($index % 4) + 1);
            }
            $mingguKe = min(4, max(1, $mingguKe));

            $key = 'minggu ' . $mingguKe;
            $mingguan[$key]['residu'] += $residu;
            $mingguan[$key]['organik'] += $organik;
            $mingguan[$key]['anorganik'] += $anorganik;
            $mingguan[$key]['count'] += 1;

            $rekapSampah->push((object) [
                'id' => $row->id_sampah,
                'tanggal' => $row->tanggal,
                'minggu_ke' => $mingguKe,
                'residu' => $residu,
                'organik' => $organik,
                'anorganik' => $anorganik,
            ]);
        }

        $jumlahData = $rekapSampah->count();
        $rataKategori = [
            'residu' => $jumlahData > 0 ? round($totalResidu / $jumlahData, 1) : 0,
            'organik' => $jumlahData > 0 ? round($totalOrganik / $jumlahData, 1) : 0,
            'anorganik' => $jumlahData > 0 ? round($totalAnorganik / $jumlahData, 1) : 0,
        ];

        // Urutkan data rekap terbaru di posisi atas tabel
        $rekapSampah = $rekapSampah->reverse()->values();

        return view('petugas.sampah.index', compact(
            'totalResidu',
            'totalOrganik',
            'totalAnorganik',
            'rekapSampah',
            'tanggalFilter',
            'mingguan',
            'rataKategori'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'   => 'required|date',
            'minggu_ke' => 'required|integer|min:1|max:4',
            'residu'    => 'required|numeric|min:0',
            'organik'   => 'required|numeric|min:0',
            'anorganik' => 'required|numeric|min:0',
        ]);

        if (!Schema::hasColumn('data_sampah', 'minggu_ke')) {
            try {
                Schema::table('data_sampah', function ($table) {
                    $table->integer('minggu_ke')->nullable()->after('tanggal');
                });
            } catch (\Throwable $e) {}
        }

        $hasMingguCol = Schema::hasColumn('data_sampah', 'minggu_ke');
        $idRombel = auth()->user()->id_rombel ?? 1;

        $payload = [
            'tanggal'        => $request->tanggal,
            'residu_gram'    => (float) $request->residu,
            'organik_gram'   => (float) $request->organik,
            'anorganik_gram' => (float) $request->anorganik,
            'id_rombel'      => $idRombel,
            'created_by'     => auth()->id() ?? 1,
            'created_at'     => now(),
            'updated_at'     => now(),
        ];

        if ($hasMingguCol) {
            $payload['minggu_ke'] = (int) $request->minggu_ke;
        }

        DB::table('data_sampah')->insert($payload);

        return redirect()->route('petugas.sampah.index')->with('success', 'Data sampah Minggu ke-' . $request->minggu_ke . ' berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal'   => 'required|date',
            'minggu_ke' => 'required|integer|min:1|max:4',
            'residu'    => 'required|numeric|min:0',
            'organik'   => 'required|numeric|min:0',
            'anorganik' => 'required|numeric|min:0',
        ]);

        $hasMingguCol = Schema::hasColumn('data_sampah', 'minggu_ke');

        $payload = [
            'tanggal'        => $request->tanggal,
            'residu_gram'    => (float) $request->residu,
            'organik_gram'   => (float) $request->organik,
            'anorganik_gram' => (float) $request->anorganik,
            'updated_at'     => now(),
        ];

        if ($hasMingguCol) {
            $payload['minggu_ke'] = (int) $request->minggu_ke;
        }

        DB::table('data_sampah')->where('id_sampah', $id)->update($payload);

        return redirect()->route('petugas.sampah.index')->with('success', 'Data sampah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('data_sampah')->where('id_sampah', $id)->delete();
        return redirect()->route('petugas.sampah.index')->with('success', 'Data sampah berhasil dihapus!');
    }
}