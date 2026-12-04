<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UsersExport;
use App\Exports\UsersTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\UsersImport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $role = trim((string) $request->input('role', ''));

        $users = User::with('hakAkses')
            ->filter($search, $role)
            ->orderBy('id_user', 'desc')
            ->paginate(15)
            ->withQueryString();

        $totalUsers = User::count();
        $totalPetugas = User::whereHas('hakAkses', function ($q): void {
            $q->whereRaw('LOWER(nama_hak) = ?', ['petugas']);
        })->count();
        $totalAdmin = User::whereHas('hakAkses', function ($q): void {
            $q->whereRaw('LOWER(nama_hak) = ?', ['admin']);
        })->count();

        return view('admin.users.index', compact(
            'users',
            'search',
            'role',
            'totalUsers',
            'totalPetugas',
            'totalAdmin'
        ));
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ], [
            'file.required' => 'Pilih file Excel/CSV terlebih dahulu.',
            'file.mimes' => 'Format file harus berupa .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $import = new UsersImport();

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Gagal memproses file Excel: ' . $e->getMessage());
        }

        $createdCount = $import->getCreatedCount();
        $failures = $import->getFailures();

        if ($createdCount === 0 && empty($failures)) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Tidak ada data akun yang ditemukan di dalam file yang diunggah.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('import_summary', [
                'created_count' => $createdCount,
                'failed_count' => count($failures),
                'failures' => $failures,
            ]);
    }

    public function downloadTemplate(): BinaryFileResponse
    {
        return Excel::download(new UsersTemplateExport(), 'Template-Import-Akun-Petugas.xlsx');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $search = trim((string) $request->input('search', ''));
        $role = trim((string) $request->input('role', ''));

        return Excel::download(
            new UsersExport($search, $role),
            'Data-Akun-User-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function resetPassword(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Password akun \"{$user->username}\" berhasil direset.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ((int) Auth::id() === (int) $user->id_user) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan untuk login.');
        }

        $nama = $user->username;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun \"{$nama}\" berhasil dihapus.");
    }
}
