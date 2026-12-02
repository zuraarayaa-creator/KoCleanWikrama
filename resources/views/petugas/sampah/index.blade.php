@extends('layouts.petugas')

@section('title', 'Data Sampah dan Grafik - KOCLEAN')

@section('content')
<div class="max-w-6xl w-full mx-auto px-4 sm:px-8 py-8 space-y-12 bg-[#F1FAF1]">

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-green-100 border border-green-300 text-green-800 text-xs md:text-sm font-bold flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="underline font-bold">Tutup</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-red-100 border border-red-300 text-red-700 text-xs md:text-sm font-bold">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- =========================================================
         FRAME 8: DATA SAMPAH DAN GRAFIK
         ========================================================= -->
    <section class="space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#154720]">Data Sampah dan grafik :</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Rekap sampah Periode {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
            </p>
        </div>

        <!-- 3 Kartu Total Sampah Persis Frame 8 -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-4xl">
            <!-- Total Residu -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/sampah.png') }}" alt="Residu" class="w-9 h-9 object-contain"
                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/3299/3299935.png';">
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-800">Total Residu</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-[#154720] leading-tight">
                        {{ number_format($totalResidu, 0, ',', '.') }} grm
                    </p>
                    <p class="text-[10px] text-gray-400">Sampah Anti Terpakai</p>
                </div>
            </div>

            <!-- Total Organik (Warna Lebih Tua Sedikit) -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/daun.png') }}" alt="Organik" class="w-9 h-9 object-contain"
                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/628/628283.png';">
                </div>
                <div>
                    <p class="text-[11px] font-bold text-[#15803D]">Total Organik</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-[#154720] leading-tight">
                        {{ number_format($totalOrganik, 0, ',', '.') }} grm
                    </p>
                    <p class="text-[10px] text-gray-400">Sisa Makanan, Daun</p>
                </div>
            </div>

            <!-- Total Anorganik -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/botol.png') }}" alt="Anorganik" class="w-9 h-9 object-contain"
                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/824/824239.png';">
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-800">Total Anorganik</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-[#154720] leading-tight">
                        {{ number_format($totalAnorganik, 0, ',', '.') }} grm
                    </p>
                    <p class="text-[10px] text-gray-400">Botol, Kertas Plastik</p>
                </div>
            </div>
        </div>

        <!-- 2 Card Grafik Berdampingan Persis Frame 8 -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Grafik Batang Mingguan (Minggu 1 s/d Minggu 4) -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-3">
                    <h3 class="text-sm sm:text-base font-extrabold text-[#154720]">grafik sampah mingguan :</h3>
                    
                    <!-- Legend Titik Bulat Persis Figma -->
                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-[#18381E]"></span> Residu
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-[#15803D]"></span> Organik
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-[#86EFAC]"></span> Anorganik
                        </span>
                    </div>
                </div>

                <div class="h-64 sm:h-72 w-full">
                    <canvas id="barChartMingguan"></canvas>
                </div>

                <!-- Rata-rata Otomatis -->
                <div class="grid grid-cols-3 gap-2 pt-2 border-t border-gray-100 text-center text-xs">
                    <div class="bg-gray-50 rounded-xl p-2">
                        <span class="text-gray-500 block text-[10px]">Rata-rata Residu</span>
                        <span class="font-extrabold text-[#18381E]">{{ $rataKategori['residu'] }} grm</span>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-2">
                        <span class="text-gray-500 block text-[10px]">Rata-rata Organik</span>
                        <span class="font-extrabold text-[#15803D]">{{ $rataKategori['organik'] }} grm</span>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-2">
                        <span class="text-gray-500 block text-[10px]">Rata-rata Anorganik</span>
                        <span class="font-extrabold text-[#154720]">{{ $rataKategori['anorganik'] }} grm</span>
                    </div>
                </div>
            </div>

            <!-- "Yang Bulet Itu" (Donut Chart Persis Frame 8) -->
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-sm font-extrabold text-[#154720]">Proporsi Sampah :</h3>
                    <span class="text-[10px] text-gray-400">Total Akumulasi</span>
                </div>

                <div class="relative h-56 sm:h-64 w-full flex items-center justify-center my-auto">
                    <canvas id="donutChartSampah"></canvas>
                </div>

                <!-- Persentase & Gram Ringkas -->
                @php
                    $grandTotal = $totalResidu + $totalOrganik + $totalAnorganik;
                    $pResidu = $grandTotal > 0 ? round(($totalResidu / $grandTotal) * 100, 1) : 0;
                    $pOrganik = $grandTotal > 0 ? round(($totalOrganik / $grandTotal) * 100, 1) : 0;
                    $pAnorganik = $grandTotal > 0 ? round(($totalAnorganik / $grandTotal) * 100, 1) : 0;
                @endphp
                <div class="space-y-1.5 pt-3 border-t border-gray-100 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="inline-flex items-center gap-1.5 text-gray-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#18381E]"></span> Residu:
                        </span>
                        <span class="font-extrabold text-gray-900">{{ $pResidu }}%</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="inline-flex items-center gap-1.5 text-gray-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#15803D]"></span> Organik:
                        </span>
                        <span class="font-extrabold text-gray-900">{{ $pOrganik }}%</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="inline-flex items-center gap-1.5 text-gray-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#86EFAC]"></span> Anorganik:
                        </span>
                        <span class="font-extrabold text-gray-900">{{ $pAnorganik }}%</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Garis Pemisah -->
    <hr class="border-green-800/20 my-6">

    <!-- =========================================================
         FRAME 9: REKAP DATA SAMPAH (TABEL & TOMBOL INPUT)
         ========================================================= -->
    <section class="space-y-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#154720]">Rekap Data Sampah :</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Catatan Sampah Dan Total Sampah Harian</p>
        </div>

        <!-- Filter Tanggal & Tombol Tambah Kolom Persis Frame 9 -->
        <div class="flex flex-wrap items-center justify-end gap-3">
            <form action="{{ route('petugas.sampah.index') }}" method="GET" class="flex items-center gap-2">
                <input type="date" name="tanggal" value="{{ $tanggalFilter }}" onchange="this.form.submit()"
                    class="px-3.5 py-1.5 rounded-xl bg-white border border-gray-300 text-xs font-semibold text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#154720]">
                @if (!empty($tanggalFilter))
                    <a href="{{ route('petugas.sampah.index') }}" class="text-xs text-red-600 hover:underline font-bold">Reset</a>
                @endif
            </form>

            <button type="button" onclick="bukaModalTambahSampah()"
                class="bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition active:scale-95">
                + Tambah Kolom
            </button>
        </div>

        <!-- Tabel Rekap Sampah Persis Frame 9 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-400 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-center border-collapse">
                    <thead>
                        <tr class="bg-[#18381E] text-white font-bold">
                            <th class="py-3 px-3 border-r border-green-800 w-12">No</th>
                            <th class="py-3 px-4 border-r border-green-800">TGL</th>
                            <th class="py-3 px-4 border-r border-green-800 w-32">Minggu</th>
                            <th class="py-3 px-4 border-r border-green-800">Residu</th>
                            <th class="py-3 px-4 border-r border-green-800">Organik</th>
                            <th class="py-3 px-4 border-r border-green-800">Anorganik</th>
                            <!-- HEADER AKSI -->
                            <th class="py-3 px-4 w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-400 text-gray-800 font-medium">
                        @forelse ($rekapSampah as $index => $item)
                            <tr class="hover:bg-green-50/40 transition">
                                <td class="py-3 px-3 border-r border-gray-400 font-bold">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 border-r border-gray-400">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 font-bold text-xs">
                                    <span class="px-2.5 py-1 rounded-full bg-green-100 text-[#154720]">
                                        Minggu {{ $item->minggu_ke }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 font-semibold">
                                    {{ number_format($item->residu, 0, ',', '.') }} grm
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 font-semibold">
                                    {{ number_format($item->organik, 0, ',', '.') }} grm
                                </td>
                                <td class="py-3 px-4 border-r border-gray-400 font-semibold">
                                    {{ number_format($item->anorganik, 0, ',', '.') }} grm
                                </td>
                                <!-- TOMBOL AKSI TULISAN EDIT & HAPUS -->
                                <td class="py-3 px-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Tulisan Edit -->
                                        <button type="button"
                                            onclick="bukaModalEditSampah({{ $item->id }}, '{{ $item->tanggal }}', {{ $item->minggu_ke }}, {{ $item->residu }}, {{ $item->organik }}, {{ $item->anorganik }})"
                                            class="px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition active:scale-95">
                                            Edit
                                        </button>

                                        <!-- Tombol Tulisan Hapus -->
                                        <form action="{{ route('petugas.sampah.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data sampah ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-sm transition active:scale-95">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-gray-400 text-xs">
                                    Belum ada data rekap sampah. Klik <strong>+ Tambah Kolom</strong> untuk mulai menginput.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

<!-- =========================================================
     MODAL TAMBAH & EDIT DATA SAMPAH
     (INPUT MINGGU 1 SAMPAI MINGGU 4)
     ========================================================= -->
<div id="modalSampah" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl border border-gray-200">
        <div class="flex items-center justify-between mb-5">
            <h3 id="modalSampahTitle" class="text-lg font-extrabold text-[#154720]">Tambah Data Sampah</h3>
            <button type="button" onclick="tutupModalSampah()" class="text-gray-400 hover:text-gray-700 font-bold text-lg">✕</button>
        </div>

        <form id="formSampah" action="{{ route('petugas.sampah.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="methodSampah" value="POST">

            <!-- PILIHAN MINGGU 1 S/D MINGGU 4 -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Pilih Minggu Ke- :</label>
                <div class="grid grid-cols-4 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="minggu_ke" value="1" id="m1" class="peer hidden" checked>
                        <div class="py-2 text-center text-xs font-extrabold rounded-xl border border-gray-300 peer-checked:bg-[#154720] peer-checked:text-white peer-checked:border-[#154720] hover:bg-gray-50 transition">
                            Minggu 1
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="minggu_ke" value="2" id="m2" class="peer hidden">
                        <div class="py-2 text-center text-xs font-extrabold rounded-xl border border-gray-300 peer-checked:bg-[#154720] peer-checked:text-white peer-checked:border-[#154720] hover:bg-gray-50 transition">
                            Minggu 2
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="minggu_ke" value="3" id="m3" class="peer hidden">
                        <div class="py-2 text-center text-xs font-extrabold rounded-xl border border-gray-300 peer-checked:bg-[#154720] peer-checked:text-white peer-checked:border-[#154720] hover:bg-gray-50 transition">
                            Minggu 3
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="minggu_ke" value="4" id="m4" class="peer hidden">
                        <div class="py-2 text-center text-xs font-extrabold rounded-xl border border-gray-300 peer-checked:bg-[#154720] peer-checked:text-white peer-checked:border-[#154720] hover:bg-gray-50 transition">
                            Minggu 4
                        </div>
                    </label>
                </div>
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Cek :</label>
                <input type="date" name="tanggal" id="sampahTanggal" value="{{ date('Y-m-d') }}" required
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#154720]">
            </div>

            <!-- Input 3 Kategori Sampah (gram) -->
            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#18381E]"></span> Residu (gram) :
                    </label>
                    <input type="number" step="0.01" name="residu" id="sampahResidu" placeholder="Contoh: 100" required
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#154720]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#15803D]"></span> Organik (gram) :
                    </label>
                    <input type="number" step="0.01" name="organik" id="sampahOrganik" placeholder="Contoh: 200" required
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#154720]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1 flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#86EFAC]"></span> Anorganik (gram) :
                    </label>
                    <input type="number" step="0.01" name="anorganik" id="sampahAnorganik" placeholder="Contoh: 100" required
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#154720]">
                </div>
            </div>

            <!-- Tombol Batal & Simpan -->
            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="tutupModalSampah()"
                    class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-bold text-gray-600 hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" id="btnSubmitSampah"
                    class="px-5 py-2 rounded-xl bg-[#23C55E] hover:bg-[#1da850] text-white text-xs font-bold shadow-sm transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================
     JAVASCRIPT: GRAFIK BAR & GRAFIK DONAT
     ========================================================= -->
<script>
    const mingguanData = @json($mingguan);
    const totalResidu = Number(@json($totalResidu));
    const totalOrganik = Number(@json($totalOrganik));
    const totalAnorganik = Number(@json($totalAnorganik));

    document.addEventListener('DOMContentLoaded', function () {
        // 1. GRAFIK BATANG MINGGUAN (MINGGU 1 S/D MINGGU 4)
        const ctxBar = document.getElementById('barChartMingguan');
        if (ctxBar) {
            new Chart(ctxBar.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['minggu 1', 'minggu 2', 'minggu 3', 'minggu 4'],
                    datasets: [
                        {
                            label: 'Residu',
                            data: [
                                Number(mingguanData['minggu 1']?.residu ?? 0),
                                Number(mingguanData['minggu 2']?.residu ?? 0),
                                Number(mingguanData['minggu 3']?.residu ?? 0),
                                Number(mingguanData['minggu 4']?.residu ?? 0),
                            ],
                            backgroundColor: '#18381E', // Hijau tua pekat
                            borderRadius: 4,
                            barPercentage: 0.7,
                            categoryPercentage: 0.6
                        },
                        {
                            label: 'Organik',
                            data: [
                                Number(mingguanData['minggu 1']?.organik ?? 0),
                                Number(mingguanData['minggu 2']?.organik ?? 0),
                                Number(mingguanData['minggu 3']?.organik ?? 0),
                                Number(mingguanData['minggu 4']?.organik ?? 0),
                            ],
                            backgroundColor: '#15803D', // Hijau organik lebih tua sedikit
                            borderRadius: 4,
                            barPercentage: 0.7,
                            categoryPercentage: 0.6
                        },
                        {
                            label: 'Anorganik',
                            data: [
                                Number(mingguanData['minggu 1']?.anorganik ?? 0),
                                Number(mingguanData['minggu 2']?.anorganik ?? 0),
                                Number(mingguanData['minggu 3']?.anorganik ?? 0),
                                Number(mingguanData['minggu 4']?.anorganik ?? 0),
                            ],
                            backgroundColor: '#86EFAC', // Hijau muda
                            borderRadius: 4,
                            barPercentage: 0.7,
                            categoryPercentage: 0.6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#E2E8F0' },
                            ticks: { font: { size: 10 } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 11, weight: 'bold' } }
                        }
                    }
                }
            });
        }

        // 2. GRAFIK LINGKARAN (DOUGHNUT)
        const ctxDonut = document.getElementById('donutChartSampah');
        if (ctxDonut) {
            const hasData = (totalResidu + totalOrganik + totalAnorganik) > 0;
            new Chart(ctxDonut.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: hasData ? ['Anorganik', 'Organik', 'Residu'] : ['Belum Ada Data'],
                    datasets: [{
                        data: hasData ? [totalAnorganik, totalOrganik, totalResidu] : [1],
                        backgroundColor: hasData ? ['#86EFAC', '#15803D', '#18381E'] : ['#E2E8F0'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: {
                            position: 'left',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 8,
                                font: { size: 11, weight: '600' }
                            }
                        }
                    }
                }
            });
        }
    });

    // --- MODAL TAMBAH & EDIT DATA SAMPAH ---
    function bukaModalTambahSampah() {
        document.getElementById('modalSampahTitle').textContent = 'Tambah Data Sampah';
        document.getElementById('formSampah').action = "{{ route('petugas.sampah.store') }}";
        document.getElementById('methodSampah').value = 'POST';
        document.getElementById('m1').checked = true;
        document.getElementById('sampahTanggal').value = "{{ date('Y-m-d') }}";
        document.getElementById('sampahResidu').value = '';
        document.getElementById('sampahOrganik').value = '';
        document.getElementById('sampahAnorganik').value = '';
        document.getElementById('btnSubmitSampah').textContent = 'Simpan';

        document.getElementById('modalSampah').classList.remove('hidden');
        document.getElementById('modalSampah').classList.add('flex');
    }

    function bukaModalEditSampah(id, tanggal, mingguKe, residu, organik, anorganik) {
        document.getElementById('modalSampahTitle').textContent = 'Edit Data Sampah';
        document.getElementById('formSampah').action = `/petugas/sampah/${id}`;
        document.getElementById('methodSampah').value = 'PUT';

        const rMinggu = document.getElementById('m' + mingguKe);
        if (rMinggu) rMinggu.checked = true;

        document.getElementById('sampahTanggal').value = tanggal;
        document.getElementById('sampahResidu').value = residu;
        document.getElementById('sampahOrganik').value = organik;
        document.getElementById('sampahAnorganik').value = anorganik;
        document.getElementById('btnSubmitSampah').textContent = 'Update Data';

        document.getElementById('modalSampah').classList.remove('hidden');
        document.getElementById('modalSampah').classList.add('flex');
    }

    function tutupModalSampah() {
        document.getElementById('modalSampah').classList.add('hidden');
        document.getElementById('modalSampah').classList.remove('flex');
    }
</script>
@endsection