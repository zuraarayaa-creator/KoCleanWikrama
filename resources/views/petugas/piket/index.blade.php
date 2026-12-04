@extends('layouts.petugas')

@section('title', 'Piket & Inventaris Toilet - KOCLEAN')

@section('content')
@php
    $tanggal = $tanggal ?? request('tanggal', now()->toDateString());
    $search = $search ?? request('search', '');
    $totalLokasi = $totalLokasi ?? 0;
    $sudahDibersihkan = $sudahDibersihkan ?? ($piketSelesai ?? 0);
    $pikets = $pikets ?? ($piketList ?? collect());
    $inventaris = $inventaris ?? ($inventarisList ?? collect());
    $rombels = $rombels ?? ($rombelList ?? collect());
    $lokasis = $lokasis ?? ($lokasiList ?? collect());
    $barangs = $barangs ?? ($barangList ?? collect());
@endphp

<div class="max-w-5xl w-full mx-auto px-6 md:px-10 py-10 space-y-12 bg-[#F1FAF1]">

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-green-100 border border-green-300 text-green-800 text-xs md:text-sm font-bold flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="underline font-bold">Tutup</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-red-100 border border-red-300 text-red-700 text-xs md:text-sm font-bold">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="space-y-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#154720]">Piket Toilet :</h1>
            <p class="text-xs md:text-sm text-gray-500 mt-1">Rekap Petugas Kokurikuler yang menjaga piket dan Murid Piket</p>
        </div>

        <div class="flex flex-wrap items-center gap-6">
            <div class="bg-white px-6 py-4 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 w-72">
                <div class="w-12 h-12 flex items-center justify-center flex-shrink-0">
                    <img src="{{ asset('images/toilet.jpg') }}" alt="Toilet" class="w-10 h-10 object-contain">
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-800">Total Toilet Sekolah</p>
                    <p class="text-base font-extrabold text-gray-600 mt-0.5">{{ $totalLokasi }} LOKASI</p>
                </div>
            </div>

            <div class="bg-white px-6 py-4 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 w-72">
                <div class="w-12 h-12 flex items-center justify-center flex-shrink-0">
                    <img src="{{ asset('images/tangan.png') }}" alt="Dibersihkan" class="w-10 h-10 object-contain">
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-800">Total yang sudah Dibersihkan</p>
                    <p class="text-base font-extrabold text-[#154720] mt-0.5">{{ $sudahDibersihkan }} LOKASI</p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <form action="{{ route('petugas.piket.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                @if (request()->filled('tanggal'))
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                @endif
                <div class="relative flex-1 sm:w-72">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-gray-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari petugas, rombel, lokasi, status, murid..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl bg-white border border-gray-300 text-xs font-medium text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
                </div>
                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    Cari
                </button>
                @if (!empty($search) || request()->filled('tanggal'))
                    <a href="{{ route('petugas.piket.index') }}"
                        class="px-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                        Reset
                    </a>
                @endif
            </form>

            <div class="flex items-center gap-3 ml-auto">
                <form action="{{ route('petugas.piket.index') }}" method="GET" class="flex items-center">
                    @if (!empty($search))
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                    <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                        class="px-3.5 py-1.5 rounded-xl bg-white border border-gray-300 text-xs font-semibold text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
                </form>

                <button type="button" onclick="bukaModalTambah()"
                    class="bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition">
                    + Tambah Kolom
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-400 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-center border-collapse">
                    <thead>
                        <tr class="bg-[#18381E] text-white font-bold">
                            <th class="py-3 px-3 border-r border-green-800 w-12">No</th>
                            <th class="py-3 px-4 border-r border-green-800">Nama Petugas</th>
                            <th class="py-3 px-4 border-r border-green-800 w-28">Rombel</th>
                            <th class="py-3 px-4 border-r border-green-800">Lokasi Toilet</th>
                            <th class="py-3 px-4 border-r border-green-800 w-36">Status</th>
                            <th class="py-3 px-4 border-r border-green-800">Nama Murid</th>
                            <th class="py-3 px-3 w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-400 text-gray-800 font-medium">
                        @forelse ($pikets as $index => $piket)
                            @php
                                $piketId = $piket->id_piket ?? $piket->id ?? ($index + 1);
                                $statusVal = ($piket->status ?? '') === 'Selesai' ? 'Baik' : ($piket->status ?? 'Blm Diisi');
                                $ketVal = $piket->keterangan ?? $piket->catatan ?? $piket->nama_murid ?? '-';
                                $statusClass = match ($statusVal) {
                                    'Baik' => 'bg-green-100 text-green-800 border-green-400',
                                    'Cukup' => 'bg-orange-100 text-orange-800 border-orange-400',
                                    'Kurang' => 'bg-red-100 text-red-800 border-red-400',
                                    default => 'bg-gray-100 text-gray-700 border-gray-300',
                                };
                            @endphp
                            <tr class="hover:bg-green-50/40 transition">
                                <td class="py-3 px-3 border-r border-gray-400 font-bold">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 border-r border-gray-400 font-semibold text-gray-900">
                                    {{ $piket->petugas->nama_petugas ?? $piket->nama_petugas ?? 'Isi' }}
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 text-xs font-semibold">
                                    {{ $piket->petugas->rombel->nama_rombel ?? $piket->nama_rombel ?? 'Isi' }}
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 text-xs font-semibold text-gray-700">
                                    {{ $piket->lokasi->nama_lokasi ?? $piket->nama_lokasi ?? '-' }}
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400">
                                    <form action="{{ route('petugas.piket.update', $piketId) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="warnaiStatusSelect(this); this.form.submit()"
                                            class="px-3 py-1 rounded-full text-xs font-extrabold border cursor-pointer focus:outline-none transition {{ $statusClass }}">
                                            <option value="Blm Diisi" class="bg-white text-gray-700" {{ $statusVal == 'Blm Diisi' ? 'selected' : '' }}>Blm Diisi</option>
                                            <option value="Baik" class="bg-white text-green-800" {{ $statusVal == 'Baik' ? 'selected' : '' }}>Baik</option>
                                            <option value="Cukup" class="bg-white text-orange-800" {{ $statusVal == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                                            <option value="Kurang" class="bg-white text-red-800" {{ $statusVal == 'Kurang' ? 'selected' : '' }}>Kurang</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 text-xs whitespace-pre-line">
                                    {{ ($ketVal === '-' || $ketVal === '') ? 'Isi' : $ketVal }}
                                </td>
                                <td class="py-3 px-2">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button"
                                            data-id="{{ $piketId }}"
                                            data-petugas="{{ $piket->petugas->nama_petugas ?? $piket->nama_petugas ?? '' }}"
                                            data-rombel="{{ $piket->petugas->id_rombel ?? $piket->id_rombel ?? '' }}"
                                            data-lokasi="{{ $piket->id_lokasi ?? '' }}"
                                            data-status="{{ $statusVal }}"
                                            data-murid="{{ ($ketVal === '-' || $ketVal === '') ? '' : $ketVal }}"
                                            onclick="bukaModalEditDariBtn(this)"
                                            class="px-2.5 py-1 rounded-lg bg-[#D9EC4D] hover:bg-[#c5d83b] text-gray-800 text-[11px] font-bold transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('petugas.piket.destroy', $piketId) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus baris piket ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1 rounded-lg bg-[#561C1C] hover:bg-[#3f1313] text-white text-[11px] font-bold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-gray-400 text-xs">
                                    Belum ada jadwal piket. Klik <strong>+ Tambah Kolom</strong> di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <hr class="border-green-800/20 my-4">

    <section id="sectionInventaris" class="space-y-6">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#154720]">Inventaris Toilet :</h2>
                <p class="text-xs md:text-sm text-gray-500 mt-1">Cek kondisi barang di setiap toilet</p>
            </div>

            <button type="button" onclick="bukaModalTambahInventaris()"
                class="bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition active:scale-95">
                + Tambah Kolom
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-400 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs md:text-sm text-center border-collapse">
                    <thead>
                        <tr class="bg-[#18381E] text-white font-bold">
                            <th class="py-3 px-4 border-r border-green-800">Lokasi</th>
                            <th class="py-3 px-4 border-r border-green-800">Barang</th>
                            <th class="py-3 px-3 border-r border-green-800 w-16">Jml</th>
                            <th class="py-3 px-4 border-r border-green-800 w-28">Kondisi</th>
                            <th class="py-3 px-4 border-r border-green-800 w-28">Tgl Cek</th>
                            <th class="py-3 px-4 border-r border-green-800">Petugas</th>
                            <th class="py-3 px-4 border-r border-green-800">Keterangan</th>
                            <th class="py-3 px-3 w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-400 text-gray-800 font-medium">
                        @forelse ($inventaris as $inv)
                            @php
                                $invId = $inv->id_inventaris ?? $inv->id ?? 0;
                                $rawKet = $inv->keterangan ?? '';
                                $namaPetugas = $inv->creator->nama_lengkap ?? $inv->creator->username ?? 'Petugas';
                                $keteranganMurni = '';

                                $decoded = json_decode($rawKet, true);
                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                    $namaPetugas = !empty($decoded['petugas']) ? $decoded['petugas'] : $namaPetugas;
                                    $keteranganMurni = $decoded['keterangan'] ?? '';
                                } elseif (preg_match('/(?:Dicek oleh:\s*)([^)]+)/', $rawKet, $m)) {
                                    $namaPetugas = trim($m[1]);
                                    $keteranganMurni = trim(preg_replace('/\s*\(?Dicek oleh:[^)]+\)?\s*/', '', $rawKet));
                                } else {
                                    $keteranganMurni = $rawKet;
                                }
                            @endphp
                            <tr class="hover:bg-green-50/40 transition">
                                <td class="py-3 px-4 border-r border-gray-400 font-semibold">{{ $inv->lokasi->nama_lokasi ?? $inv->nama_lokasi ?? '-' }}</td>
                                <td class="py-3 px-4 border-r border-gray-400">{{ $inv->barang->nama_barang ?? $inv->nama_barang ?? '-' }}</td>
                                <td class="py-3 px-3 border-r border-gray-400 font-bold">{{ $inv->jumlah ?? 1 }}</td>
                                <td class="py-3 px-4 border-r border-gray-400">
                                    @if (($inv->kondisi ?? '') === 'Habis')
                                        <span class="px-3.5 py-1 rounded-full text-xs font-extrabold bg-[#F6B76B] text-[#783B04]">
                                            Habis
                                        </span>
                                    @else
                                        <span class="px-3.5 py-1 rounded-full text-xs font-extrabold bg-[#D9534F] text-white">
                                            Rusak
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400">
                                    {{ \Carbon\Carbon::parse($inv->tanggal_cek ?? now())->format('d/m/Y') }}
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 text-xs">
                                    <span class="font-bold text-gray-900 block">{{ $namaPetugas }}</span>
                                    <span class="text-[11px] text-gray-500 font-normal">({{ ucfirst($inv->creator->hakAkses->nama_hak ?? 'Petugas') }})</span>
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 text-xs text-gray-600">
                                    {{ !empty($keteranganMurni) && $keteranganMurni !== '-' ? $keteranganMurni : '-' }}
                                </td>
                                <td class="py-3 px-2">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button"
                                            onclick="editInventaris({{ $invId }}, @js($inv->lokasi->nama_lokasi ?? $inv->nama_lokasi ?? ''), @js($inv->barang->nama_barang ?? $inv->nama_barang ?? ''), '{{ $inv->kondisi ?? 'Habis' }}', '{{ $inv->tanggal_cek ?? now()->toDateString() }}', {{ $inv->jumlah ?? 1 }}, @js($namaPetugas), @js($keteranganMurni))"
                                            class="px-2.5 py-1 rounded-lg bg-[#D9EC4D] hover:bg-[#c5d83b] text-gray-800 text-[11px] font-bold transition">
                                            Edit
                                        </button>
                                        <form action="{{ route('petugas.inventaris.destroy', $invId) }}" method="POST"
                                            onsubmit="return confirm('Hapus laporan inventaris barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1 rounded-lg bg-[#561C1C] hover:bg-[#3f1313] text-white text-[11px] font-bold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-7 text-center text-gray-400 text-xs">
                                    Belum ada data inventaris barang. Klik tombol <strong>+ Tambah Kolom</strong> di atas untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

<div id="modalPiket" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl border border-gray-200">
        <div class="flex items-center justify-between mb-5">
            <h3 id="modalPiketTitle" class="text-lg font-extrabold text-[#154720]">Tambah Jadwal Piket Toilet</h3>
            <button type="button" onclick="tutupModalPiket()" class="text-gray-400 hover:text-gray-700 font-bold text-lg">✕</button>
        </div>

        <form id="formPiket" action="{{ route('petugas.piket.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="methodPiket" value="POST">
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Petugas Kokurikuler</label>
                <input type="text" name="nama_petugas" id="piketNamaPetugas" placeholder="Contoh: sira" required
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Rombel</label>
                    <select name="id_rombel" id="piketIdRombel" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:outline-none">
                        @foreach ($rombels as $r)
                            <option value="{{ $r->id_rombel ?? $r->id }}">{{ $r->nama_rombel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Lokasi Toilet</label>
                    <select name="id_lokasi" id="piketIdLokasi" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:outline-none">
                        @foreach ($lokasis as $loc)
                            <option value="{{ $loc->id_lokasi ?? $loc->id }}">{{ $loc->nama_lokasi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Status</label>
                <select name="status" id="piketStatus" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm bg-white focus:outline-none">
                    <option value="Blm Diisi">Blm Diisi</option>
                    <option value="Baik">Baik</option>
                    <option value="Cukup">Cukup</option>
                    <option value="Kurang">Kurang</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Murid Piket (Enter per murid)</label>
                <textarea name="nama_murid" id="piketNamaMurid" rows="3" placeholder="Contoh:&#10;rita&#10;ratih"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#154720]"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="tutupModalPiket()" class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-600 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit" id="btnSubmitPiket" class="px-5 py-2 rounded-xl bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold shadow-sm">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<div id="modalInventaris" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-7 md:p-8 shadow-2xl border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h3 id="modalInvTitle" class="text-base md:text-lg font-bold text-[#154720]">From input Barang</h3>
            <button type="button" onclick="tutupModalInventaris()" class="text-gray-400 hover:text-gray-700 font-bold text-lg">✕</button>
        </div>

        <form id="formInventaris" action="{{ route('petugas.inventaris.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="methodInv" value="POST">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                <div class="space-y-4">
                    <div class="grid grid-cols-3 items-center gap-2">
                        <label class="text-xs font-extrabold text-gray-900">Lokasi Toilet :</label>
                        <div class="col-span-2">
                            <input type="text" name="nama_lokasi" id="invLokasi" list="listLokasi" required
                                placeholder="......"
                                class="w-full px-4 py-2 rounded-full border border-gray-400 text-xs text-center focus:text-left focus:outline-none focus:ring-2 focus:ring-[#154720]">
                            <datalist id="listLokasi">
                                @foreach ($lokasis as $loc)
                                    <option value="{{ $loc->nama_lokasi }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-center gap-2">
                        <label class="text-xs font-extrabold text-gray-900">Nama Barang :</label>
                        <div class="col-span-2">
                            <input type="text" name="nama_barang" id="invBarang" list="listBarang" required
                                placeholder="......"
                                class="w-full px-4 py-2 rounded-full border border-gray-400 text-xs text-center focus:text-left focus:outline-none focus:ring-2 focus:ring-[#154720]">
                            <datalist id="listBarang">
                                @foreach ($barangs as $brg)
                                    <option value="{{ $brg->nama_barang }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-center gap-2">
                        <label class="text-xs font-extrabold text-gray-900">Kondisi barang :</label>
                        <div class="col-span-2">
                            <input type="hidden" name="kondisi" id="invKondisi" value="Habis">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-gray-400 bg-white">
                                <button type="button" id="btnHabis" onclick="pilihKondisi('Habis')"
                                    class="px-4 py-1 rounded-full text-xs font-extrabold bg-[#F6B76B] text-[#783B04] shadow-sm transition">
                                    Habis
                                </button>
                                <button type="button" id="btnRusak" onclick="pilihKondisi('Rusak')"
                                    class="px-4 py-1 rounded-full text-xs font-extrabold bg-[#E06666] text-white opacity-70 hover:opacity-100 transition">
                                    Rusak
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-3 items-center gap-2">
                        <label class="text-xs font-extrabold text-gray-900">Tanggal cek :</label>
                        <div class="col-span-2">
                            <input type="date" name="tanggal_cek" id="invTanggal" value="{{ date('Y-m-d') }}" required
                                class="w-full px-4 py-2 rounded-full border border-gray-400 text-xs font-bold text-gray-800 text-center focus:outline-none focus:ring-2 focus:ring-[#154720]">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-center gap-2">
                        <label class="text-xs font-extrabold text-gray-900">Petugas :</label>
                        <div class="col-span-2">
                            <input type="text" name="petugas_text" id="invPetugas" required
                                value="{{ Auth::user()->nama_lengkap ?? Auth::user()->username ?? 'Petugas' }}"
                                placeholder="Nama petugas..."
                                class="w-full px-4 py-2 rounded-full border border-gray-400 text-xs text-center focus:text-left focus:outline-none focus:ring-2 focus:ring-[#154720]">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-center gap-2">
                        <label class="text-xs font-extrabold text-gray-900">Jumlah barang :</label>
                        <div class="col-span-2">
                            <input type="number" name="jumlah" id="invJumlah" value="1" min="1" required
                                class="w-full px-4 py-2 rounded-full border border-gray-400 text-xs text-center focus:outline-none focus:ring-2 focus:ring-[#154720]">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-center gap-2">
                        <label class="text-xs font-extrabold text-gray-900">Keterangan :</label>
                        <div class="col-span-2">
                            <input type="text" name="keterangan" id="invKeterangan"
                                placeholder="(Opsional, boleh kosong)"
                                class="w-full px-4 py-2 rounded-full border border-gray-400 text-xs text-center focus:text-left focus:outline-none focus:ring-2 focus:ring-[#154720]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex justify-end gap-2.5">
                <button type="button" onclick="tutupModalInventaris()"
                    class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-600 hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" id="btnSimpanInv"
                    class="px-6 py-2 rounded-xl bg-[#23C55E] hover:bg-[#1da850] text-white font-extrabold text-xs shadow-sm transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function warnaiStatusSelect(selectEl) {
        selectEl.classList.remove(
            'bg-green-100', 'text-green-800', 'border-green-400',
            'bg-orange-100', 'text-orange-800', 'border-orange-400',
            'bg-red-100', 'text-red-800', 'border-red-400',
            'bg-gray-100', 'text-gray-700', 'border-gray-300'
        );

        if (selectEl.value === 'Baik') {
            selectEl.classList.add('bg-green-100', 'text-green-800', 'border-green-400');
        } else if (selectEl.value === 'Cukup') {
            selectEl.classList.add('bg-orange-100', 'text-orange-800', 'border-orange-400');
        } else if (selectEl.value === 'Kurang') {
            selectEl.classList.add('bg-red-100', 'text-red-800', 'border-red-400');
        } else {
            selectEl.classList.add('bg-gray-100', 'text-gray-700', 'border-gray-300');
        }
    }

    function bukaModalTambah() {
        document.getElementById('modalPiketTitle').textContent = 'Tambah Jadwal Piket Toilet';
        document.getElementById('formPiket').action = "{{ route('petugas.piket.store') }}";
        document.getElementById('methodPiket').value = 'POST';
        document.getElementById('piketNamaPetugas').value = '';
        document.getElementById('piketNamaMurid').value = '';
        document.getElementById('piketStatus').value = 'Blm Diisi';
        document.getElementById('btnSubmitPiket').textContent = 'Simpan';

        document.getElementById('modalPiket').classList.remove('hidden');
        document.getElementById('modalPiket').classList.add('flex');
    }

    function bukaModalEditDariBtn(btn) {
        const id = btn.dataset.id;
        document.getElementById('modalPiketTitle').textContent = 'Edit Jadwal Piket Toilet';
        document.getElementById('formPiket').action = `/petugas/piket-toilet/${id}`;
        document.getElementById('methodPiket').value = 'PATCH';
        document.getElementById('piketNamaPetugas').value = btn.dataset.petugas || '';
        if (btn.dataset.rombel && document.getElementById('piketIdRombel')) document.getElementById('piketIdRombel').value = btn.dataset.rombel;
        if (btn.dataset.lokasi && document.getElementById('piketIdLokasi')) document.getElementById('piketIdLokasi').value = btn.dataset.lokasi;
        const st = btn.dataset.status === 'Selesai' ? 'Baik' : (btn.dataset.status || 'Blm Diisi');
        document.getElementById('piketStatus').value = st;
        document.getElementById('piketNamaMurid').value = btn.dataset.murid || '';
        document.getElementById('btnSubmitPiket').textContent = 'Update Data';

        document.getElementById('modalPiket').classList.remove('hidden');
        document.getElementById('modalPiket').classList.add('flex');
    }

    function tutupModalPiket() {
        document.getElementById('modalPiket').classList.add('hidden');
        document.getElementById('modalPiket').classList.remove('flex');
    }

    function bukaModalTambahInventaris() {
        document.getElementById('modalInvTitle').textContent = 'From input Barang';
        document.getElementById('formInventaris').action = "{{ route('petugas.inventaris.store') }}";
        document.getElementById('methodInv').value = 'POST';
        document.getElementById('invLokasi').value = '';
        document.getElementById('invBarang').value = '';
        document.getElementById('invTanggal').value = "{{ date('Y-m-d') }}";
        document.getElementById('invJumlah').value = 1;
        document.getElementById('invPetugas').value = "{{ Auth::user()->nama_lengkap ?? Auth::user()->username ?? 'Petugas' }}";
        document.getElementById('invKeterangan').value = '';
        document.getElementById('btnSimpanInv').textContent = 'Simpan';
        pilihKondisi('Habis');

        document.getElementById('modalInventaris').classList.remove('hidden');
        document.getElementById('modalInventaris').classList.add('flex');
    }

    function editInventaris(id, lokasi, barang, kondisi, tanggal, jumlah, petugas, keterangan) {
        document.getElementById('modalInvTitle').textContent = 'Edit Input Barang';
        document.getElementById('formInventaris').action = `/petugas/inventaris/${id}`;
        document.getElementById('methodInv').value = 'PUT';
        document.getElementById('invLokasi').value = lokasi;
        document.getElementById('invBarang').value = barang;
        document.getElementById('invTanggal').value = tanggal;
        document.getElementById('invJumlah').value = jumlah;
        document.getElementById('invPetugas').value = petugas;
        document.getElementById('invKeterangan').value = keterangan === '-' ? '' : keterangan;
        document.getElementById('btnSimpanInv').textContent = 'Update Data Barang';
        pilihKondisi(kondisi);

        document.getElementById('modalInventaris').classList.remove('hidden');
        document.getElementById('modalInventaris').classList.add('flex');
    }

    function tutupModalInventaris() {
        document.getElementById('modalInventaris').classList.add('hidden');
        document.getElementById('modalInventaris').classList.remove('flex');
    }

    function pilihKondisi(kondisi) {
        document.getElementById('invKondisi').value = kondisi;
        const btnHabis = document.getElementById('btnHabis');
        const btnRusak = document.getElementById('btnRusak');

        if (kondisi === 'Habis') {
            btnHabis.className = 'px-4 py-1 rounded-full text-xs font-extrabold bg-[#F6B76B] text-[#783B04] shadow-sm transition';
            btnRusak.className = 'px-4 py-1 rounded-full text-xs font-extrabold bg-[#E06666] text-white opacity-70 hover:opacity-100 transition';
        } else {
            btnRusak.className = 'px-4 py-1 rounded-full text-xs font-extrabold bg-[#D9534F] text-white shadow-sm transition';
            btnHabis.className = 'px-4 py-1 rounded-full text-xs font-extrabold bg-[#F6B76B] text-[#783B04] opacity-70 hover:opacity-100 transition';
        }
    }
</script>
@endsection