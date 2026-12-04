@extends('layouts.admin')

@section('title', 'Rekap Kehadiran - KOCLEAN')

@section('content')
@php
    $kebersihanList = collect($kebersihanList ?? ($rekapList ?? ($kehadiranList ?? collect())));
    $jagaPiketList = collect($jagaPiketList ?? collect());
    $tanggalFilter = $tanggalFilter ?? request('tanggal', '');
    $searchKebersihan = $searchKebersihan ?? request('search_kebersihan', '');
    $searchJagaPiket = $searchJagaPiket ?? request('search_jaga_piket', '');
@endphp

<div class="max-w-6xl w-full mx-auto px-4 sm:px-8 py-8 space-y-8 bg-[#F1FAF1]">

    <!-- Header & Bagian Kebersihan -->
    <section class="space-y-4">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#154720]">Petugas Kokurikuler :</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Catatan kehadiran kebersihan &amp; kegiatan kokurikuler KOCLEAN (Mode Lihat &amp; Export)</p>
                <p class="text-xl sm:text-2xl font-extrabold text-[#154720] mt-4">Kebersihan</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form action="{{ url()->current() }}" method="GET" class="flex flex-wrap items-center gap-2">
                    @if (!empty($tanggalFilter))
                        <input type="hidden" name="tanggal" value="{{ $tanggalFilter }}">
                    @endif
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
                        class="bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition cursor-pointer">
                        Cari
                    </button>
                    @if (!empty($searchKebersihan))
                        <a href="{{ url()->current() . (!empty($tanggalFilter) || !empty($searchJagaPiket) ? '?' . http_build_query(array_filter(['tanggal' => $tanggalFilter, 'search_jaga_piket' => $searchJagaPiket])) : '') }}"
                            class="px-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                            Reset
                        </a>
                    @endif
                </form>

                <button type="button" onclick="exportTabelBiasaExcel('tabelAdminKebersihan', 'Rekap-Kehadiran-Kebersihan.xls')"
                    class="bg-[#18381E] hover:bg-[#122a16] text-white text-xs sm:text-sm font-bold px-5 py-2 rounded-xl shadow-sm transition cursor-pointer">
                    Export Excel
                </button>
            </div>
        </div>

    <!-- Tabel Kebersihan (Read-Only untuk Admin) -->
    <div class="bg-white border border-gray-300 rounded-md overflow-x-auto shadow-sm">
        <table id="tabelAdminKebersihan" class="w-full min-w-[700px] table-fixed text-xs border-collapse border border-gray-300">
            <thead>
                <tr class="bg-[#18381E] text-white font-bold">
                    <th class="w-12 py-2.5 px-2 border border-gray-300 text-center align-middle">No</th>
                    <th class="w-24 py-2.5 px-2 border border-gray-300 text-center align-middle">Tanggal</th>
                    <th class="w-[28%] py-2.5 px-3 border border-gray-300 text-left align-middle">Nama Murid</th>
                    <th class="w-[34%] py-2.5 px-3 border border-gray-300 text-center align-middle">Kegiatan</th>
                    <th class="w-28 py-2.5 px-2 border border-gray-300 text-center align-middle">Status</th>
                </tr>
            </thead>
            <tbody class="text-gray-800">
                @forelse ($kebersihanList as $i => $row)
                    @php
                        $namaMurid = trim((string) ($row->nama_murid ?? ($row->nama_petugas ?? ($row->nama ?? '-'))));
                        $kegiatanRaw = $row->kegiatan ?? $row->keterangan ?? $row->catatan ?? '-';

                        $kegiatanLines = [];
                        foreach (preg_split('/\r\n|\r|\n/', (string) $kegiatanRaw) as $line) {
                            $clean = trim((string) $line);
                            if ($clean !== '') {
                                $kegiatanLines[] = $clean;
                            }
                        }
                        $kegiatanTampil = !empty($kegiatanLines) ? implode("\n", $kegiatanLines) : '-';

                        $tglRaw = $row->tanggal ?? now()->toDateString();
                        try {
                            $tglTampil = $row->tanggal_format ?? \Carbon\Carbon::parse($tglRaw)->format('d/m/y');
                        } catch (\Throwable $e) {
                            $tglTampil = (string) $tglRaw;
                        }

                        $statusTampil = trim((string) ($row->status ?? 'Hadir'));
                    @endphp
                    <tr class="odd:bg-white even:bg-gray-50/70">
                        <td class="py-2.5 px-2 border border-gray-300 font-semibold text-center align-middle">{{ $i + 1 }}</td>
                        <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">{{ $tglTampil }}</td>
                        <td class="py-2.5 px-3 border border-gray-300 text-left align-middle break-words">{{ $namaMurid !== '' ? $namaMurid : '-' }}</td>
                        <td class="py-2.5 px-3 border border-gray-300 text-center align-middle break-words whitespace-pre-line">{{ $kegiatanTampil }}</td>
                        <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#154720] font-semibold">
                                {{ $statusTampil !== '' ? $statusTampil : 'Hadir' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-5 px-3 border border-gray-300 text-center text-gray-400 align-middle">
                            Belum ada data kebersihan / kokurikuler.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </section>

    <!-- Bagian Jaga Piket (Read-Only untuk Admin) -->
    <section class="space-y-4">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#154720]">Jaga Piket :</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Daftar petugas jaga piket harian (Mode Lihat &amp; Export)</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form action="{{ url()->current() }}" method="GET" class="flex flex-wrap items-center gap-2">
                    @if (!empty($tanggalFilter))
                        <input type="hidden" name="tanggal" value="{{ $tanggalFilter }}">
                    @endif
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
                        class="bg-[#18381E] hover:bg-[#122a16] text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition cursor-pointer">
                        Cari
                    </button>
                    @if (!empty($searchJagaPiket))
                        <a href="{{ url()->current() . (!empty($tanggalFilter) || !empty($searchKebersihan) ? '?' . http_build_query(array_filter(['tanggal' => $tanggalFilter, 'search_kebersihan' => $searchKebersihan])) : '') }}"
                            class="px-3 py-2 rounded-xl bg-white border border-gray-300 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                            Reset
                        </a>
                    @endif
                </form>

                <button type="button" onclick="exportTabelBiasaExcel('tabelAdminJagaPiket', 'Rekap-Jaga-Piket.xls')"
                    class="bg-[#18381E] hover:bg-[#122a16] text-white text-xs sm:text-sm font-bold px-5 py-2 rounded-xl shadow-sm transition cursor-pointer">
                    Export Excel
                </button>
            </div>
        </div>

        <div class="bg-white border border-gray-300 rounded-md overflow-x-auto shadow-sm">
            <table id="tabelAdminJagaPiket" class="w-full min-w-[700px] table-fixed text-xs border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-[#18381E] text-white font-bold">
                        <th class="w-12 py-2.5 px-2 border border-gray-300 text-center align-middle">No</th>
                        <th class="w-24 py-2.5 px-2 border border-gray-300 text-center align-middle">Tanggal</th>
                        <th class="w-[28%] py-2.5 px-3 border border-gray-300 text-left align-middle">Nama Murid</th>
                        <th class="w-[34%] py-2.5 px-3 border border-gray-300 text-center align-middle">Kegiatan</th>
                        <th class="w-28 py-2.5 px-2 border border-gray-300 text-center align-middle">Status</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800">
                    @forelse ($jagaPiketList as $i => $row)
                        @php
                            $namaMurid = trim((string) ($row->nama_murid ?? ($row->nama_petugas ?? ($row->nama ?? '-'))));
                            $kegiatanRaw = $row->kegiatan ?? $row->keterangan ?? $row->catatan ?? '-';
                            $kegiatanLines = [];
                            foreach (preg_split('/\r\n|\r|\n/', (string) $kegiatanRaw) as $line) {
                                $clean = trim((string) $line);
                                if ($clean !== '') {
                                    $kegiatanLines[] = $clean;
                                }
                            }
                            $kegiatanTampil = !empty($kegiatanLines) ? implode("\n", $kegiatanLines) : '-';

                            $tglRaw = $row->tanggal ?? now()->toDateString();
                            try {
                                $tglTampil = $row->tanggal_format ?? \Carbon\Carbon::parse($tglRaw)->format('d/m/y');
                            } catch (\Throwable $e) {
                                $tglTampil = (string) $tglRaw;
                            }

                            $statusTampil = trim((string) ($row->status ?? 'Hadir'));
                        @endphp
                        <tr class="odd:bg-white even:bg-gray-50/70">
                            <td class="py-2.5 px-2 border border-gray-300 font-semibold text-center align-middle">{{ $i + 1 }}</td>
                            <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">{{ $tglTampil }}</td>
                            <td class="py-2.5 px-3 border border-gray-300 text-left align-middle break-words">{{ $namaMurid !== '' ? $namaMurid : '-' }}</td>
                            <td class="py-2.5 px-3 border border-gray-300 text-center align-middle break-words whitespace-pre-line">{{ $kegiatanTampil }}</td>
                            <td class="py-2.5 px-2 border border-gray-300 text-center align-middle whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#154720] font-semibold">
                                    {{ $statusTampil !== '' ? $statusTampil : 'Hadir' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 px-3 border border-gray-300 text-center text-gray-400 align-middle">
                                Belum ada data jaga piket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Filter Tanggal -->
    <form action="{{ url()->current() }}" method="GET" class="flex flex-wrap items-center gap-3 pt-1">
        @if (!empty($searchKebersihan))
            <input type="hidden" name="search_kebersihan" value="{{ $searchKebersihan }}">
        @endif
        @if (!empty($searchJagaPiket))
            <input type="hidden" name="search_jaga_piket" value="{{ $searchJagaPiket }}">
        @endif
        <label for="filterTanggal" class="text-xs sm:text-sm font-bold text-gray-800">Filter Tanggal :</label>
        <input id="filterTanggal" type="date" name="tanggal" value="{{ $tanggalFilter }}"
            class="px-3.5 py-2 rounded-xl bg-white border border-gray-300 text-xs sm:text-sm text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#18381E]">
        <button type="submit"
            class="bg-[#18381E] hover:bg-[#122a16] text-white text-xs sm:text-sm font-bold px-5 py-2 rounded-xl shadow-sm transition cursor-pointer">
            Terapkan
        </button>
        @if (!empty($tanggalFilter))
            <a href="{{ url()->current() . (!empty($searchKebersihan) || !empty($searchJagaPiket) ? '?' . http_build_query(array_filter(['search_kebersihan' => $searchKebersihan, 'search_jaga_piket' => $searchJagaPiket])) : '') }}" class="text-xs font-bold text-red-600 hover:underline">Reset</a>
        @endif
    </form>

</div>

<script>
function escapeHtmlExcel(str) {
    return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function exportTabelBiasaExcel(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;

    let bodyHtml = '';

    table.querySelectorAll('thead tr').forEach(tr => {
        bodyHtml += '<tr>';
        tr.querySelectorAll('th').forEach(th => {
            const label = escapeHtmlExcel(th.innerText.trim());
            bodyHtml += `<th style="border:1px solid #000000; padding:6px 10px; text-align:center; vertical-align:middle; font-weight:bold;">${label}</th>`;
        });
        bodyHtml += '</tr>';
    });

    table.querySelectorAll('tbody tr').forEach(tr => {
        const tds = tr.querySelectorAll('td');
        if (tds.length === 1 && tds[0].getAttribute('colspan')) {
            const colspan = tds[0].getAttribute('colspan');
            const msg = escapeHtmlExcel(tds[0].innerText.trim());
            bodyHtml += `<tr><td colspan="${colspan}" style="border:1px solid #000000; padding:6px 10px; text-align:center;">${msg}</td></tr>`;
            return;
        }

        bodyHtml += '<tr>';
        tds.forEach(td => {
            const rawText = td.innerText || '';
            const lines = rawText
                .replace(/\r\n|\r|\n/g, '\n')
                .split('\n')
                .map(s => s.trim())
                .filter(s => s.length > 0);

            const formattedCell = lines.map(escapeHtmlExcel).join('<br>');
            bodyHtml += `<td style="border:1px solid #000000; padding:6px 10px; text-align:center; vertical-align:middle; white-space:pre-line; mso-data-placement:same-cell;">${formattedCell}</td>`;
        });
        bodyHtml += '</tr>';
    });

    const excelDoc = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:x="urn:schemas-microsoft-com:office:excel"
              xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
            <style>
                table { border-collapse: collapse; font-family: Calibri, Arial, sans-serif; font-size: 11pt; }
                th, td { border: 1px solid #000000; mso-data-placement: same-cell; }
            </style>
        </head>
        <body>
          
}
</script>
@endsection