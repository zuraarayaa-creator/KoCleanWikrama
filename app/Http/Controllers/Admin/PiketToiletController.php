<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Petugas\PiketToiletController as PetugasPiketToiletController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PiketToiletController extends Controller
{
    public function index(Request $request)
    {
        // Ambil seluruh data & hitungan "sudahDibersihkan" langsung dari controller petugas
        $petugasView = app(PetugasPiketToiletController::class)->index($request);
        $data = $petugasView->getData();

        return view('admin.piket.index', $data);
    }

    public function updateStatus(Request $request, $id)
    {
        DB::table('piket_toilet')
            ->where('id_piket', $id)
            ->update([
                'status' => $request->status ?? 'Baik',
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Status piket berhasil diperbarui!');
    }
}