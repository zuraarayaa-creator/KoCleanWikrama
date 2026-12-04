@extends('layouts.petugas')

@section('title', 'Petugas Kokurikuler - KOCLEAN')

@section('content')
@php
    $kehadiranList = $kehadiranList ?? collect();
    $kebersihanList = $kebersihanList ?? $kehadiranList;
    $jagaPiketList = $jagaPiketList ?? collect();
    $searchKebersihan = $searchKebersihan ?? request('search_kebersihan', '');
    $searchJagaPiket = $searchJagaPiket ?? request('search_jaga_piket', '');
@endphp

<div class="max-w-6xl w-full mx-auto px-4 sm:px-8 py-8 space-y-10 bg-[#F1FAF1]">

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-300 px-4 py-3 text-xs font-semibold text-[#154720]">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error') || $errors->any())
        <div class="rounded-xl bg-red-50 border border-red-300 px-4 py-3 text-xs font-semibold text-red-700">
            {{ session('error') ?? $errors->first() }}
        </div>
    @endif

    <!-- Bagian Kebersihan & Petugas Kokurikuler -->
    <section class="space-y-4">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#154720]">Petugas Kokurikuler :</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Catatan kehadiran kebersihan &amp; kegiatan kokurikuler KOCLEAN.</p>
                <p class="text-xl sm:text-2xl font-extrabold text-[#154720] mt-4">Kebersihan</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form action="{{ route('petugas.kehadiran.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                    @if (!empty($searchJagaPiket))
                        <input type="hidden" name="search_jaga_piket" value="{{ $searchJagaPiket }}">
                    @endif
                    <div class="relative w-56 sm:w-64">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                            </svg>
                        </span>
                        <input type="text" name="search_kebersihan" value="{{ $searchKebersihan }}" placeholder="Cari kebersihan..."
                            class="w-full pl-9 pr-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-medium text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
                    </div>
                    <button type="submit"
                        class="px-3.5 py-2 rounded-xl bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        Cari
                    </button>
                    @if (!empty($searchKebersihan))
                        <a href="{{ route('petugas.kehadiran.index', array_filter(['search_jaga_piket' => $searchJagaPiket])) }}"
                            class="px-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                            Reset
                        </a>
                    @endif
                </form>

                <button type="button" onclick="bukaModalTambahKokurikuler('Kebersihan')"
                    class="px-4 py-2 rounded-xl bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold shadow-sm transition active:scale-95 cursor-pointer">
                    + Tambah Data
                </button>
            </div>
        </div>

        <div class="bg-white border border-gray-300 rounded-md overflow-x-auto shadow-sm">
            <table class="w-full min-w-[740px] table-fixed text-xs border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-[#18381E] text-white font-bold">
                        <th class="w-12 py-2.5 px-2 border border-gray-300 text-center align-middle">No</th>
                        <th class="w-24 py-2.5 px-2 border border-gray-300 text-center align-middle">Tanggal</th>
                        <th class="w-[28%] py-2.5 px-3 border border-gray-300 text-left align-middle">Nama Murid</th>
                        <th class="w-[28%] py-2.5 px-3 border border-gray-300 text-center align-middle">Kegiatan</th>
                        <th class="w-24 py-2.5 px-2 border border-gray-300 text-center align-middle">Status</th>
                        <th class="w-32 py-2.5 px-2 border border-gray-300 text-center align-middle">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800">
                    @forelse ($kebersihanList as $i => $row)
                        @php
                            $namaBersih = trim((string) ($row->nama_petugas ?? ''));
                            $kegiatanBersih = trim((string) ($row->kegiatan ?? ''));
                        @endphp
                        <tr class="odd:bg-white even:bg-gray-50/70">
                            <td class="py-2.5 px-2 border border-gray-300 font-semibold text-center align-middle">{{ $i + 1 }}</td>
                            <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/y') }}
                            </td>
                            <td class="py-2.5 px-3 border border-gray-300 text-left align-middle break-words">
                                {{ $namaBersih }}
                            </td>
                            <td class="py-2.5 px-3 border border-gray-300 text-center align-middle break-words">
                                {{ $kegiatanBersih }}
                            </td>
                            <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-[#154720] font-semibold">
                                    {{ trim((string) ($row->status ?? 'Hadir')) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <button type="button"
                                        data-id="{{ $row->id ?? ($i + 1) }}"
                                        data-tanggal="{{ $row->tanggal }}"
                                        data-nama="{{ $namaBersih }}"
                                        data-kegiatan="{{ $kegiatanBersih }}"
                                        data-status="{{ trim((string) ($row->status ?? 'Hadir')) }}"
                                        onclick="bukaModalEditKokurikuler(this)"
                                        class="px-2.5 py-1 rounded bg-amber-100 hover:bg-amber-200 text-amber-900 font-semibold cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('petugas.kehadiran.destroy', $row->id ?? ($i + 1)) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded bg-red-100 hover:bg-red-200 text-red-700 font-semibold cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 px-3 border border-gray-300 text-center text-gray-400 align-middle">Belum ada data kebersihan / kokurikuler.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Bagian Jaga Piket -->
    <section class="space-y-4">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#154720]">Jaga Piket :</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Daftar petugas jaga piket harian.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form action="{{ route('petugas.kehadiran.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                    @if (!empty($searchKebersihan))
                        <input type="hidden" name="search_kebersihan" value="{{ $searchKebersihan }}">
                    @endif
                    <div class="relative w-56 sm:w-64">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                            </svg>
                        </span>
                        <input type="text" name="search_jaga_piket" value="{{ $searchJagaPiket }}" placeholder="Cari jaga piket..."
                            class="w-full pl-9 pr-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-medium text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
                    </div>
                    <button type="submit"
                        class="px-3.5 py-2 rounded-xl bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        Cari
                    </button>
                    @if (!empty($searchJagaPiket))
                        <a href="{{ route('petugas.kehadiran.index', array_filter(['search_kebersihan' => $searchKebersihan])) }}"
                            class="px-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                            Reset
                        </a>
                    @endif
                </form>

                <button type="button" onclick="bukaModalTambahKokurikuler('Jaga Piket')"
                    class="px-4 py-2 rounded-xl bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold shadow-sm transition active:scale-95 cursor-pointer">
                    + Tambah Jaga Piket
                </button>
            </div>
        </div>

        <div class="bg-white border border-gray-300 rounded-md overflow-x-auto shadow-sm">
            <table class="w-full min-w-[740px] table-fixed text-xs border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-[#18381E] text-white font-bold">
                        <th class="w-12 py-2.5 px-2 border border-gray-300 text-center align-middle">No</th>
                        <th class="w-24 py-2.5 px-2 border border-gray-300 text-center align-middle">Tanggal</th>
                        <th class="w-[28%] py-2.5 px-3 border border-gray-300 text-left align-middle">Nama Murid</th>
                        <th class="w-[28%] py-2.5 px-3 border border-gray-300 text-center align-middle">Kegiatan</th>
                        <th class="w-24 py-2.5 px-2 border border-gray-300 text-center align-middle">Status</th>
                        <th class="w-32 py-2.5 px-2 border border-gray-300 text-center align-middle">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800">
                    @forelse ($jagaPiketList as $i => $row)
                        @php
                            $namaBersih = trim((string) ($row->nama_petugas ?? ''));
                            $kegiatanBersih = trim((string) ($row->kegiatan ?? ''));
                        @endphp
                        <tr class="odd:bg-white even:bg-gray-50/70">
                            <td class="py-2.5 px-2 border border-gray-300 font-semibold text-center align-middle">{{ $i + 1 }}</td>
                            <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/y') }}
                            </td>
                            <td class="py-2.5 px-3 border border-gray-300 text-left align-middle break-words">
                                {{ $namaBersih }}
                            </td>
                            <td class="py-2.5 px-3 border border-gray-300 text-center align-middle break-words">
                                {{ $kegiatanBersih }}
                            </td>
                            <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-[#154720] font-semibold">
                                    {{ trim((string) ($row->status ?? 'Hadir')) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <button type="button"
                                        data-id="{{ $row->id ?? ($i + 1) }}"
                                        data-tanggal="{{ $row->tanggal }}"
                                        data-nama="{{ $namaBersih }}"
                                        data-kegiatan="{{ $kegiatanBersih }}"
                                        data-status="{{ trim((string) ($row->status ?? 'Hadir')) }}"
                                        onclick="bukaModalEditKokurikuler(this)"
                                        class="px-2.5 py-1 rounded bg-amber-100 hover:bg-amber-200 text-amber-900 font-semibold cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('petugas.kehadiran.destroy', $row->id ?? ($i + 1)) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded bg-red-100 hover:bg-red-200 text-red-700 font-semibold cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 px-3 border border-gray-300 text-center text-gray-400 align-middle">Belum ada data jaga piket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<!-- Modal Tambah / Edit Kokurikuler & Jaga Piket -->
<div id="modalKokurikuler" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-lg w-full max-w-md p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 id="modalKokurikulerTitle" class="text-base font-extrabold text-[#154720]">Tambah Data</h3>
            <button type="button" onclick="tutupModalKokurikuler()" class="text-gray-400 hover:text-gray-700 font-bold text-lg leading-none cursor-pointer">&times;</button>
        </div>

        <form id="formKokurikuler" action="{{ route('petugas.kehadiran.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="formKokurikulerMethod" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="kTanggal" class="block font-bold text-gray-700 mb-1">Tanggal</label>
                    <input id="kTanggal" type="date" name="tanggal" value="{{ now()->toDateString() }}" required
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 text-gray-800">
                </div>
                <div>
                    <label for="kStatus" class="block font-bold text-gray-700 mb-1">Status</label>
                    <select id="kStatus" name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-gray-800">
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="kNama" class="block font-bold text-gray-700 mb-1">Nama Murid</label>
                <input id="kNama" type="text" name="nama_petugas" required
                    placeholder="Nama murid"
                    class="w-full px-3 py-2 rounded-lg border border-gray-300 text-gray-800">
            </div>

            <div>
                <label for="kKegiatan" class="block font-bold text-gray-700 mb-1">Kegiatan</label>
                <input id="kKegiatan" type="text" name="kegiatan" value="Kebersihan"
                    class="w-full px-3 py-2 rounded-lg border border-gray-300 text-gray-800">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModalKokurikuler()"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-[#23C55E] hover:bg-[#1da850] text-white font-bold cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>



<script>
function bukaModalTambahKokurikuler(kegiatanDefault) {
    const modal = document.getElementById('modalKokurikuler');
    const form = document.getElementById('formKokurikuler');
    document.getElementById('modalKokurikulerTitle').textContent = 'Tambah ' + (kegiatanDefault || 'Data');
    form.action = "{{ route('petugas.kehadiran.store') }}";
    document.getElementById('formKokurikulerMethod').value = 'POST';
    document.getElementById('kTanggal').value = "{{ now()->toDateString() }}";
    document.getElementById('kStatus').value = 'Hadir';
    document.getElementById('kNama').value = '';
    document.getElementById('kKegiatan').value = kegiatanDefault || 'Kebersihan';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function bukaModalEditKokurikuler(btn) {
    const modal = document.getElementById('modalKokurikuler');
    const form = document.getElementById('formKokurikuler');
    const id = btn.dataset.id;
    document.getElementById('modalKokurikulerTitle').textContent = 'Edit Data';
    form.action = "{{ url('/petugas/kehadiran') }}/" + id;
    document.getElementById('formKokurikulerMethod').value = 'PUT';
    document.getElementById('kTanggal').value = btn.dataset.tanggal || '';
    document.getElementById('kStatus').value = btn.dataset.status || 'Hadir';
    document.getElementById('kNama').value = (btn.dataset.nama || '').trim();
    document.getElementById('kKegiatan').value = (btn.dataset.kegiatan || 'Kebersihan').trim();
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function tutupModalKokurikuler() {
    const modal = document.getElementById('modalKokurikuler');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endsection