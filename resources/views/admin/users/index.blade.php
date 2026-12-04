@extends('layouts.admin')

@section('title', 'Akun User - KOCLEAN')

@section('content')
<div class="max-w-6xl w-full mx-auto px-4 sm:px-8 py-8 space-y-6 bg-[#F1FAF1]">

    <!-- Notifikasi Sukses / Error -->
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-green-100 border border-green-300 text-green-800 text-xs sm:text-sm font-bold flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="underline font-bold cursor-pointer">Tutup</button>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-2xl bg-red-100 border border-red-300 text-red-700 text-xs sm:text-sm font-bold flex items-center justify-between shadow-sm">
            <span>{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="underline font-bold cursor-pointer">Tutup</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-red-100 border border-red-300 text-red-700 text-xs sm:text-sm font-bold shadow-sm">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('import_summary'))
        @php
            $summary = session('import_summary');
            $createdCount = (int) ($summary['created_count'] ?? 0);
            $failedCount = (int) ($summary['failed_count'] ?? 0);
            $failures = $summary['failures'] ?? [];
        @endphp
        <div class="rounded-2xl border {{ $createdCount > 0 ? 'bg-emerald-50 border-emerald-300' : 'bg-amber-50 border-amber-300' }} p-5 shadow-sm space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm font-extrabold text-[#154720]">
                    <span>Ringkasan Generate Akun Excel:</span>
                    <span class="px-3 py-1 rounded-full bg-green-600 text-white text-xs font-bold">
                        {{ $createdCount }} Berhasil Dibuat
                    </span>
                    @if ($failedCount > 0)
                        <span class="px-3 py-1 rounded-full bg-red-600 text-white text-xs font-bold">
                            {{ $failedCount }} Gagal / Duplikat
                        </span>
                    @endif
                </div>
                <button type="button" onclick="this.closest('.rounded-2xl').remove()" class="text-xs font-bold underline text-gray-600 cursor-pointer">
                    Tutup
                </button>
            </div>

            @if (!empty($failures))
                <div class="bg-white rounded-xl border border-red-200 overflow-x-auto max-h-56 overflow-y-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-red-50 text-red-800 font-bold">
                                <th class="py-2 px-3 border-b border-red-200 w-20">Baris</th>
                                <th class="py-2 px-3 border-b border-red-200">Nama</th>
                                <th class="py-2 px-3 border-b border-red-200">Email</th>
                                <th class="py-2 px-3 border-b border-red-200">Alasan Gagal / Duplikat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-red-100 text-gray-700">
                            @foreach ($failures as $fail)
                                <tr>
                                    <td class="py-1.5 px-3 font-bold text-red-700">Baris {{ $fail['row'] }}</td>
                                    <td class="py-1.5 px-3">{{ $fail['nama'] }}</td>
                                    <td class="py-1.5 px-3">{{ $fail['email'] }}</td>
                                    <td class="py-1.5 px-3 text-red-600 font-semibold">{{ $fail['reason'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

    <!-- Header Halaman -->
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#154720]">Akun User :</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Kelola akun petugas/user, generate massal dari file Excel, dan export data akun terdaftar.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.users.template') }}"
                class="px-4 py-2.5 rounded-xl bg-white hover:bg-gray-50 border border-[#18381E]/30 text-[#18381E] text-xs font-bold shadow-sm transition">
                Download Template Excel
            </a>

            <button type="button" onclick="bukaModalImportUser()"
                class="px-4 py-2.5 rounded-xl bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                + Generate Akun (Import Excel)
            </button>

            <a href="{{ route('admin.users.export', array_filter(['search' => $search, 'role' => $role])) }}"
                class="px-4 py-2.5 rounded-xl bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold shadow-sm transition">
                Export Excel
            </a>
        </div>
    </div>

    <!-- Ringkasan Jumlah Akun -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl">
        <div class="bg-white px-5 py-4 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-bold text-gray-500">Total Semua Akun</p>
            <p class="text-2xl font-extrabold text-[#154720] mt-1">{{ $totalUsers }}</p>
        </div>
        <div class="bg-white px-5 py-4 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-bold text-gray-500">Akun Petugas / Siswa</p>
            <p class="text-2xl font-extrabold text-[#23C55E] mt-1">{{ $totalPetugas }}</p>
        </div>
        <div class="bg-white px-5 py-4 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-bold text-gray-500">Akun Admin</p>
            <p class="text-2xl font-extrabold text-[#18381E] mt-1">{{ $totalAdmin }}</p>
        </div>
    </div>

    <!-- Search & Filter Role -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-72">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                    </svg>
                </span>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau email akun..."
                    class="w-full pl-10 pr-4 py-2 rounded-xl bg-white border border-gray-300 text-xs font-medium text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
            </div>

            <select name="role" onchange="this.form.submit()"
                class="px-3.5 py-2 rounded-xl bg-white border border-gray-300 text-xs font-semibold text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
                <option value="">Semua Role</option>
                <option value="petugas" {{ strtolower($role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="admin" {{ strtolower($role) === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>

            <button type="submit"
                class="px-4 py-2 rounded-xl bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                Cari
            </button>

            @if (!empty($search) || !empty($role))
                <a href="{{ route('admin.users.index') }}"
                    class="px-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                    Reset
                </a>
            @endif
        </form>

        <p class="text-xs text-gray-500 font-medium">
            Menampilkan <strong class="text-[#154720]">{{ $users->count() }}</strong> dari <strong>{{ $users->total() }}</strong> akun
        </p>
    </div>

    <!-- Tabel Daftar Akun User -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-300 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-xs sm:text-sm text-center border-collapse">
                <thead>
                    <tr class="bg-[#18381E] text-white font-bold">
                        <th class="py-3 px-3 border-r border-green-800 w-14">No</th>
                        <th class="py-3 px-4 border-r border-green-800 text-left">Nama</th>
                        <th class="py-3 px-4 border-r border-green-800 text-left">Email</th>
                        <th class="py-3 px-4 border-r border-green-800 w-28">Role</th>
                        <th class="py-3 px-4 border-r border-green-800 w-40">Tanggal Dibuat</th>
                        <th class="py-3 px-4 w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-800 font-medium">
                    @forelse ($users as $index => $user)
                        @php
                            $roleName = strtolower($user->hakAkses->nama_hak ?? 'petugas');
                            $isSelf = (int) Auth::id() === (int) $user->id_user;
                        @endphp
                        <tr class="hover:bg-green-50/40 transition">
                            <td class="py-3 px-3 border-r border-gray-200 font-bold">
                                {{ ($users->firstItem() ?? 0) + $index }}
                            </td>
                            <td class="py-3 px-4 border-r border-gray-200 text-left font-semibold text-gray-900">
                                {{ $user->username }}
                                @if ($isSelf)
                                    <span class="ml-1.5 text-[10px] px-2 py-0.5 rounded-full bg-green-100 text-[#154720] font-bold">Akun Anda</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 border-r border-gray-200 text-left text-gray-600">
                                {{ $user->email }}
                            </td>
                            <td class="py-3 px-4 border-r border-gray-200">
                                @if ($roleName === 'admin')
                                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-[#18381E] text-white">
                                        Admin
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-[#154720]">
                                        {{ ucfirst($roleName) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 border-r border-gray-200 text-xs text-gray-600 whitespace-nowrap">
                                {{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button"
                                        onclick="bukaModalResetPassword({{ $user->id_user }}, @js($user->username), @js($user->email))"
                                        class="px-2.5 py-1.5 rounded-lg bg-[#D9EC4D] hover:bg-[#c5d83b] text-gray-900 text-[11px] font-bold transition cursor-pointer">
                                        Reset Password
                                    </button>

                                    @if (!$isSelf)
                                        <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->username }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg bg-[#561C1C] hover:bg-[#3f1313] text-white text-[11px] font-bold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400 text-xs">
                                Tidak ada data akun user yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($users->hasPages())
        <div class="pt-2">
            {{ $users->links() }}
        </div>
    @endif

</div>

<!-- Modal Generate Akun Petugas/User (Import Excel) -->
<div id="modalImportUser" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-7 shadow-2xl border border-gray-200 space-y-5">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#154720]">Generate Akun Petugas/User</h3>
            <button type="button" onclick="tutupModalImportUser()" class="text-gray-400 hover:text-gray-700 font-bold text-lg cursor-pointer">&times;</button>
        </div>

        <div class="rounded-2xl bg-[#F4FBF7] border border-emerald-200 p-4 text-xs text-gray-700 space-y-2">
            <p class="font-bold text-[#154720]">Format Kolom Excel (berurutan):</p>
            <div class="grid grid-cols-3 gap-2 text-center font-mono text-[11px]">
                <div class="bg-white border border-emerald-200 rounded-lg py-1.5 font-bold text-[#18381E]">nama</div>
                <div class="bg-white border border-emerald-200 rounded-lg py-1.5 font-bold text-[#18381E]">email</div>
                <div class="bg-white border border-emerald-200 rounded-lg py-1.5 font-bold text-[#18381E]">password</div>
            </div>
            <p class="text-[11px] text-gray-500">
                Mendukung format <strong>.xlsx</strong>, <strong>.xls</strong>, atau <strong>.csv</strong>. Semua akun yang diimport otomatis mendapat role <strong>petugas</strong>.
            </p>
            <div>
                <a href="{{ route('admin.users.template') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#154720] underline hover:text-[#23C55E]">
                    Download Template Excel (.xlsx)
                </a>
            </div>
        </div>

        <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="fileExcelUser" class="block text-xs font-bold text-gray-700 mb-1.5">Pilih File Excel / CSV</label>
                <input id="fileExcelUser" type="file" name="file" accept=".xlsx,.xls,.csv" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-xs text-gray-700 bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#18381E] file:text-white hover:file:bg-[#122a16] cursor-pointer">
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="tutupModalImportUser()"
                    class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-600 hover:bg-gray-100 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2 rounded-xl bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold shadow-sm cursor-pointer">
                    Import &amp; Generate Akun
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reset Password -->
<div id="modalResetPassword" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl border border-gray-200 space-y-5">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#154720]">Reset Password Akun</h3>
            <button type="button" onclick="tutupModalResetPassword()" class="text-gray-400 hover:text-gray-700 font-bold text-lg cursor-pointer">&times;</button>
        </div>

        <div class="rounded-xl bg-gray-50 border border-gray-200 px-4 py-3 text-xs">
            <p class="font-bold text-gray-900" id="resetUserName">-</p>
            <p class="text-gray-500 mt-0.5" id="resetUserEmail">-</p>
        </div>

        <form id="formResetPassword" action="" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="resetPasswordInput" class="block text-xs font-bold text-gray-700 mb-1">Password Baru (min. 6 karakter)</label>
                <input id="resetPasswordInput" type="password" name="password" required minlength="6" placeholder="Masukkan password baru..."
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
            </div>

            <div>
                <label for="resetPasswordConfirm" class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Password Baru</label>
                <input id="resetPasswordConfirm" type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi password baru..."
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="tutupModalResetPassword()"
                    class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-600 hover:bg-gray-100 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2 rounded-xl bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold shadow-sm cursor-pointer">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalImportUser() {
        const modal = document.getElementById('modalImportUser');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalImportUser() {
        const modal = document.getElementById('modalImportUser');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function bukaModalResetPassword(id, nama, email) {
        document.getElementById('formResetPassword').action = `/admin/users/${id}/reset-password`;
        document.getElementById('resetUserName').textContent = nama;
        document.getElementById('resetUserEmail').textContent = email;
        document.getElementById('resetPasswordInput').value = '';
        document.getElementById('resetPasswordConfirm').value = '';

        const modal = document.getElementById('modalResetPassword');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalResetPassword() {
        const modal = document.getElementById('modalResetPassword');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
