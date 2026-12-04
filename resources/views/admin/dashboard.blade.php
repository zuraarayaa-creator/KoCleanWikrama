@extends('layouts.admin')

@section('title', 'Dashboard Admin - KOCLEAN')

@section('content')
<div class="max-w-6xl w-full mx-auto px-4 sm:px-8 py-8 space-y-10 flex-grow">
    <div class="space-y-4">
        <h1 class="text-2xl md:text-3xl font-extrabold text-[#154720] leading-snug">
            Selamat Datang di Dashboard <br> Admin!
        </h1>

        <p class="text-gray-700 text-sm md:text-base leading-relaxed max-w-2xl">
            Melalui dashboard ini, Anda dapat memantau perkembangan, melihat keaktifan, serta mengevaluasi kegiatan kebersihan siswa di lingkungan sekolah.
        </p>

        <p class="text-xs text-gray-400 pt-2">
            © 2026 KOCLEAN - SMK Wikrama Kota Bogor. Dibuat Oleh Rayyan Raina A.Y.
        </p>
    </div>

    <section class="space-y-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#154720]">Data Sampah dan grafik :</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Rekap sampah Periode {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-4xl">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/sampah.png') }}" alt="Residu" class="w-9 h-9 object-contain">
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-800">Total Residu</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-[#154720] leading-tight">
                        {{ number_format($totalResidu, 0, ',', '.') }} grm
                    </p>
                    <p class="text-[10px] text-gray-400">Sampah Anti Terpakai</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/daun.png') }}" alt="Organik" class="w-9 h-9 object-contain">
                </div>
                <div>
                    <p class="text-[11px] font-bold text-[#15803D]">Total Organik</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-[#154720] leading-tight">
                        {{ number_format($totalOrganik, 0, ',', '.') }} grm
                    </p>
                    <p class="text-[10px] text-gray-400">Sisa Makanan, Daun</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/botol.png') }}" alt="Anorganik" class="w-9 h-9 object-contain">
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-3">
                    <h3 class="text-sm sm:text-base font-extrabold text-[#154720]">grafik sampah mingguan :</h3>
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

            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-sm font-extrabold text-[#154720]">Proporsi Sampah :</h3>
                    <span class="text-[10px] text-gray-400">Total Akumulasi</span>
                </div>

                <div class="relative h-56 sm:h-64 w-full flex items-center justify-center my-auto">
                    <canvas id="donutChartSampah"></canvas>
                </div>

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

    <div class="flex items-center justify-center gap-6 pt-4 pb-2 opacity-50">
        <img src="{{ asset('images/smk-bisa-hebat.png') }}" alt="SMK Bisa Hebat" class="h-14 object-contain">
        <img src="{{ asset('images/logo-wikrama.png') }}" alt="SMK Wikrama Bogor" class="h-16 object-contain">
        <img src="{{ asset('images/imagess.jpg') }}" alt="Tut Wuri Handayani" class="h-14 object-contain">
    </div>
</div>

<script>
    const mingguanData = @json($mingguan);
    const totalResidu = Number(@json($totalResidu));
    const totalOrganik = Number(@json($totalOrganik));
    const totalAnorganik = Number(@json($totalAnorganik));

    document.addEventListener('DOMContentLoaded', function () {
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
                            backgroundColor: '#18381E',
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
                            backgroundColor: '#15803D',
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
                            backgroundColor: '#86EFAC',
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
                    maintainAspectRatio: true,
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
</script>
@endsection