<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Models\DokumentasiKebersihan;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        if (!file_exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        $search = $request->input('search');

        $dokumentasis = DokumentasiKebersihan::with('rombel')
            ->when($search, function ($query, $search) {
                $query->where('catatan_deskripsi', 'like', "%{$search}%")
                    ->orWhere('judul_kegiatan', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%")
                    ->orWhereHas('rombel', function ($q) use ($search) {
                        $q->where('nama_rombel', 'like', "%{$search}%");
                    });
            })
            ->orderBy('tanggal', 'desc')
            ->latest()
            ->get();

        return view('petugas.dokumentasi.index', compact('dokumentasis', 'search'));
    }
}