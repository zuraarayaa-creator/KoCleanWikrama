@extends('layouts.admin')

@section('title', 'Data Piket Toilet - KOCLEAN')

@section('content')
@php
    $tanggal = $tanggal ?? request('tanggal', now()->toDateString());
    $search = $search ?? request('search', '');
    $totalLokasi = $totalLokasi ?? 0;

    $rawPikets = collect($pikets ?? ($piketList ?? collect()))->sortByDesc(function ($item) {
        return (int) ($item->id_piket ?? $item->id ?? 0);
    })->values();

    $parsedPikets = [];
    $sudahDibersihkan = 0;

    foreach ($rawPikets as $piket) {
        $rawMeta = $piket->keterangan ?? $piket->catatan ?? '';
        $isJsonMeta = false;
        $metaArr = [];

        if (is_array($rawMeta)) {
            $isJsonMeta = true;
            $metaArr = $rawMeta;
        } elseif (is_string($rawMeta) && trim($rawMeta) !== '') {
            $trimmedMeta = trim($rawMeta);
            // Cek apakah string diawali { atau [ agar JSON kosong ({} / []) tidak bocor sebagai teks biasa
            if (str_starts_with($trimmedMeta, '{') || str_starts_with($trimmedMeta, '[')) {
                $decodedMeta = json_decode($trimmedMeta, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedMeta)) {
                    $isJsonMeta = true;
                    $metaArr = $decodedMeta;
                }
            }
        }

        // Ambil Nama Petugas (prioritaskan metadata piket, jangan bocorkan nama user lain jika memang kosong)
        $namaPetugas = trim((string) (
            $metaArr['nama_petugas']
            ?? $piket->nama_petugas
            ?? ($piket->petugas->nama_petugas ?? '')
        ));

        // Ambil Rombel
        $namaRombel = trim((string) (
            $metaArr['nama_rombel']
            ?? $piket->nama_rombel
            ?? ($piket->petugas->rombel->nama_rombel ?? '')
        ));

        // Ambil Lokasi
        $namaLokasi = trim((string) (
            $piket->lokasi->nama_lokasi ?? ($piket->nama_lokasi ?? '-')
        ));

        // Ambil Status
        $statusRaw = trim((string) ($piket->status ?? 'Baik'));
        $statusVal = $statusRaw === 'Selesai' ? 'Baik' : ($statusRaw !== '' ? $statusRaw : 'Baik');
        $statusClass = match ($statusVal) {
            'Baik' => 'bg-green-100 text-green-800 border-green-400',
            'Cukup' => 'bg-orange-100 text-orange-800 border-orange-400',
            'Kurang' => 'bg-red-100 text-red-800 border-red-400',
            default => 'bg-gray-100 text-gray-700 border-gray-300',
        };

        // Ambil Nama Murid tanpa membocorkan raw JSON
        $muridSource = $metaArr['nama_murid']
            ?? $piket->nama_murid
            ?? ($isJsonMeta ? ($metaArr['catatan'] ?? '') : $rawMeta);

        // Jika muridSource masih berupa JSON string array (misal: '["Budi","Siti"]'), decode dulu
        if (is_string($muridSource)) {
            $trimMurid = trim($muridSource);
            if (str_starts_with($trimMurid, '[') || str_starts_with($trimMurid, '{')) {
                $decodedMurid = json_decode($trimMurid, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedMurid)) {
                    $muridSource = $decodedMurid;
                }
            }
        }

        $muridLines = [];
        if (is_array($muridSource)) {
            foreach ($muridSource as $itemMurid) {
                $cleanLine = is_scalar($itemMurid) ? trim((string) $itemMurid) : '';
                if ($cleanLine !== '' && $cleanLine !== '-' && strtolower($cleanLine) !== 'isi') {
                    $muridLines[] = $cleanLine;
                }
            }
        } else {
            foreach (preg_split('/\r\n|\r|\n/', (string) $muridSource) as $line) {
                $cleanLine = trim((string) $line);
                if ($cleanLine !== '' && $cleanLine !== '-' && strtolower($cleanLine) !== 'isi') {
                    $muridLines[] = $cleanLine;
                }
            }
        }

        $muridTampil = !empty($muridLines) ? implode("\n", $muridLines) : 'Isi';

        $petugasLower = strtolower($namaPetugas);
        $muridLower = strtolower($muridTampil);
        $statusLower = strtolower($statusVal);

        $adaIsi = ($petugasLower !== '' && $petugasLower !== 'isi')
            || ($muridLower !== '' && $muridLower !== 'isi')
            || in_array($statusLower, ['baik', 'cukup', 'kurang', 'selesai', 'sudah', 'bersih'], true);

        if ($adaIsi) {
            $sudahDibersihkan++;
        }

        $parsedPikets[] = [
            'nama_petugas' => $namaPetugas !== '' ? $namaPetugas : 'Isi',
            'nama_rombel'  => $namaRombel !== '' ? $namaRombel : '-',
            'nama_lokasi'  => $namaLokasi !== '' ? $namaLokasi : '-',
            'status_val'   => $statusVal,
            'status_class' => $statusClass,
            'murid_tampil' => $muridTampil,
        ];
    }

    if (isset($piketSelesai) && (int) $piketSelesai > $sudahDibersihkan) {
        $sudahDibersihkan = (int) $piketSelesai;
    }
@endphp

<div class="max-w-6xl w-full mx-auto px-4 sm:px-8 py-8 space-y-6 bg-[#F1FAF1]">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#154720]">Data Piket Toilet :</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Rekap Petugas Kokurikuler yang menjaga piket dan Murid Piket (Mode Lihat &amp; Export)</p>
        </div>

        <button type="button" onclick="exportTabelKeExcel('tabelAdminPiket', 'Data-Piket-Toilet-{{ e($tanggal) }}.xls')"
            class="bg-[#18381E] hover:bg-[#122a16] text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm transition cursor-pointer">
            Export Excel
        </button>
    </div>

    <!-- Ringkasan Lokasi -->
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

    <!-- Filter Pencarian & Tanggal -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form action="{{ url()->current() }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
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
                class="bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition cursor-pointer">
                Cari
            </button>
            @if (!empty($search) || request()->filled('tanggal'))
                <a href="{{ url()->current() }}"
                    class="px-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                    Reset
                </a>
            @endif
        </form>

        <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-2 ml-auto">
            @if (!empty($search))
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
            <label for="tanggalPiketAdmin" class="text-xs font-bold text-gray-700">Tanggal :</label>
            <input id="tanggalPiketAdmin" type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                class="px-3.5 py-1.5 rounded-xl bg-white border border-gray-300 text-xs font-semibold text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
        </form>
    </div>

    <!-- Tabel Data Piket Toilet -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-400 overflow-hidden">
        <div class="overflow-x-auto">
            <table id="tabelAdminPiket" class="w-full text-sm text-center border-collapse">
                <thead>
                    <tr class="bg-[#18381E] text-white font-bold">
                        <th class="py-3 px-3 border-r border-green-800 w-12">No</th>
                        <th class="py-3 px-4 border-r border-green-800">Nama Petugas</th>
                        <th class="py-3 px-4 border-r border-green-800 w-28">Rombel</th>
                        <th class="py-3 px-4 border-r border-green-800">Lokasi Toilet</th>
                        <th class="py-3 px-4 border-r border-green-800 w-36">Status</th>
                        <th class="py-3 px-4">Nama Murid</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-400 text-gray-800 font-medium">
                    @forelse ($parsedPikets as $index => $row)
                        <tr class="hover:bg-green-50/40 transition">
                            <td class="py-3 px-3 border-r border-gray-400 font-bold">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 border-r border-gray-400 font-semibold text-gray-900">
                                {{ $row['nama_petugas'] }}
                            </td>
                            <td class="py-3 px-4 border-r border-gray-400 text-xs font-semibold whitespace-nowrap">
                                {{ $row['nama_rombel'] }}
                            </td>
                            <td class="py-3 px-4 border-r border-gray-400 text-xs font-semibold text-gray-700">
                                {{ $row['nama_lokasi'] }}
                            </td>
                            <td class="py-3 px-4 border-r border-gray-400">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold border {{ $row['status_class'] }}">
                                    {{ $row['status_val'] }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs whitespace-pre-line">{{ $row['murid_tampil'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400 text-xs">
                                Belum ada data piket toilet pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
function exportTabelKeExcel(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const clone = table.cloneNode(true);

    clone.querySelectorAll('th, td').forEach(cell => {
        const customVal = cell.getAttribute('data-export-value');
        const checkbox = cell.querySelector('input[type="checkbox"]');
        let value = customVal !== null
            ? customVal
            : (checkbox ? (checkbox.checked ? 'Sudah' : 'Belum') : cell.innerText);

        value = value.replace(/\s*\n\s*/g, ', ').replace(/\s{2,}/g, ' ').trim();
        // Cegah formula injection di Excel (=, +, -, @ di awal sel)
        if (/^[=+\-@]/.test(value)) {
            value = "'" + value;
        }
        cell.removeAttribute('class');
        cell.setAttribute('style', 'border:1px solid #cbd5e1; padding:8px 12px; text-align:center; vertical-align:middle;');
        cell.textContent = value;
    });

    clone.querySelectorAll('thead th').forEach(th => {
        th.setAttribute('style', 'border:1px solid #18381E; padding:10px 12px; background-color:#18381E; color:#ffffff; font-weight:bold; text-align:center;');
    });

    const html = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:x="urn:schemas-microsoft-com:office:excel"
              xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta charset="UTF-8">
        </head>
        <body>
           
        
</script>
@endsection