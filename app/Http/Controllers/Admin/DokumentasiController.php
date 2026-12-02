<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use App\Models\DokumentasiKebersihan;
use App\Models\Rombel;
use App\Http\Controllers\Petugas\DokumentasiController as PetugasDokumentasiController;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        // Pastikan symlink public/storage tersedia agar gambar langsung tampil
        if (!file_exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        $query = DokumentasiKebersihan::with('rombel')->orderBy('tanggal', 'desc')->latest();

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $dokumentasis = $query->get();
        $rombels = Rombel::whereIn('nama_rombel', ['PPLG X-1', 'PPLG X-2', 'PPLG X-3', 'PPLG X-4', 'PPLG X-5'])
            ->orderBy('nama_rombel')
            ->get();

        return view('admin.dokumentasi.index', compact('dokumentasis', 'rombels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_rombel' => 'required|exists:rombel,id_rombel',
            'tanggal' => 'required|date',
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'judul_kegiatan' => 'nullable|string|max:150',
            'catatan' => 'nullable|string',
        ]);

        $path = $request->file('foto')->store('dokumentasi', 'public');

        DokumentasiKebersihan::create([
            'id_rombel' => $request->id_rombel,
            'tanggal' => $request->tanggal,
            'foto_path' => $path,
            'judul_kegiatan' => $request->judul_kegiatan ?: 'Kegiatan Kebersihan',
            'catatan_deskripsi' => $request->catatan,
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Dokumentasi kebersihan berhasil diunggah!');
    }

    public function update(Request $request, $id)
    {
        $dok = DokumentasiKebersihan::findOrFail($id);

        $request->validate([
            'id_rombel' => 'required|exists:rombel,id_rombel',
            'tanggal' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'judul_kegiatan' => 'nullable|string|max:150',
            'catatan' => 'nullable|string',
        ]);

        if ($request->hasFile('foto')) {
            if ($dok->foto_path && Storage::disk('public')->exists($dok->foto_path)) {
                Storage::disk('public')->delete($dok->foto_path);
            }
            $dok->foto_path = $request->file('foto')->store('dokumentasi', 'public');
        }

        $dok->id_rombel = $request->id_rombel;
        $dok->tanggal = $request->tanggal;
        if ($request->filled('judul_kegiatan')) {
            $dok->judul_kegiatan = $request->judul_kegiatan;
        }
        $dok->catatan_deskripsi = $request->catatan;
        $dok->save();

        return back()->with('success', 'Dokumentasi kebersihan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $dok = DokumentasiKebersihan::findOrFail($id);

        if ($dok->foto_path && Storage::disk('public')->exists($dok->foto_path)) {
            Storage::disk('public')->delete($dok->foto_path);
        }

        $dok->delete();

        return back()->with('success', 'Dokumentasi berhasil dihapus!');
    }
}