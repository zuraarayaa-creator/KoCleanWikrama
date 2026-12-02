<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sampah dan Grafik Sampah - KOCLEAN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#F2F9F0] flex flex-col justify-between text-gray-900 antialiased">

    <header class="w-full bg-[#18381E] text-white sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}"
                    class="text-white hover:text-[#D9EC4D] transition text-lg font-bold leading-none" title="Kembali">
                    &larr;
                </a>
                <div class="w-10 h-10 rounded-xl bg-white p-1 flex items-center justify-center shadow-xs">
                    <img src="{{ asset('images/logo koclean.png') }}" alt="Logo KOCLEAN" class="w-full h-full object-contain">
                </div>
            </div>

            <nav class="hidden md:flex items-center gap-6 lg:gap-8 text-xs font-semibold text-center leading-snug">
                <a href="#bagian-grafik" class="hover:text-[#D9EC4D] transition">
                    Data Sampah dan<br>Grafik Sampah
                </a>
                @if (\Illuminate\Support\Facades\Route::has('admin.petugas.index'))
                    <a href="{{ route('admin.petugas.index') }}" class="hover:text-[#D9EC4D] transition">
                        Petugas<br>kokurikuler
                    </a>
                @else
                    <a href="#bagian-rekap-hari-ini" class="hover:text-[#D9EC4D] transition">
                        Petugas<br>kokurikuler
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('admin.dokumentasi.index'))
                    <a href="{{ route('admin.dokumentasi.index') }}" class="hover:text-[#D9EC4D] transition">
                        Dokumentasi
                    </a>
                @else
                    <a href="#bagian-rekap-data" class="hover:text-[#D9EC4D] transition">
                        Dokumentasi
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('admin.piket.index'))
                    <a href="{{ route('admin.piket.index') }}" class="hover:text-[#D9EC4D] transition">
                        Piket toilet
                    </a>
                @endif
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                <span class="text-xs font-semibold bg-white/10 px-3 py-1.5 rounded-full">
                    Halo, <strong>{{ auth()->user()->username ?? auth()->user()->email ?? 'admin' }}</strong>
                </span>
                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="px-3.5 py-1.5 rounded-full bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                            Logout
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    @php
        $totalResidu = $totalResidu ?? 0;
        $totalOrganik = $totalOrganik ?? 0;
        $totalAnorganik = $totalAnorganik ?? 0;
        $rekapSampah = $rekapSampah ?? collect();
        $rekapKebersihan = $rekapKebersihan ?? collect();
        $rekapJagaPiket = $rekapJagaPiket ?? collect();
        $mingguan = $mingguan ?? [
            'minggu 1' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0],
            'minggu 2' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0],
            'minggu 3' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0],
            'minggu 4' => ['residu' => 0, 'organik' => 0, 'anorganik' => 0],
        ];
        $tanggalFilter = $tanggalFilter ?? request('tanggal');
    @endphp

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-8 space-y-12">

        <!-- FRAME 8: Data Sampah dan grafik -->
        <section id="bagian-grafik" class="space-y-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#18381E]">Data Sampah dan grafik :</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Rekap sampah Periode {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-4xl">
                <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-4 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-[#18381E] shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-[#146C2E]">Total Residu</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-[#18381E] leading-tight">
                            {{ number_format($totalResidu, 0, ',', '.') }} grm
                        </p>
                        <p class="text-[10px] text-gray-400">Sampah tidak terurai</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-4 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-200 flex items-center justify-center text-[#2E7D32] shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-[#2E7D32]">Total Organik</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-[#18381E] leading-tight">
                            {{ number_format($totalOrganik, 0, ',', '.') }} grm
                        </p>
                        <p class="text-[10px] text-gray-400">Sisa makanan, daun</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-4 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-lime-50 border border-lime-200 flex items-center justify-center text-[#558B2F] shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6m-5 0v3l-2 3v10a2 2 0 002 2h4a2 2 0 002-2V9l-2-3V3" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-[#558B2F]">Total Anorganik</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-[#18381E] leading-tight">
                            {{ number_format($totalAnorganik, 0, ',', '.') }} grm
                        </p>
                        <p class="text-[10px] text-gray-400">Botol, Kertas, Plastik</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-200 shadow-xs p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <h2 class="text-xs font-extrabold text-gray-900">grafik sampah mingguan :</h2>
                        <div class="flex items-center gap-3 text-[10px] font-semibold text-gray-600">
                            <span class="flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-full bg-[#18381E] inline-block"></i> Residu</span>
                            <span class="flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-full bg-[#22C55E] inline-block"></i> Organik</span>
                            <span class="flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-full bg-[#86EFAC] inline-block"></i> Anorganik</span>
                        </div>
                    </div>
                    <div class="h-52">
                        <canvas id="grafikMingguanCanvas"></canvas>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-2xl border border-gray-200 shadow-xs p-5 flex items-center justify-center">
                    <div class="w-full h-52 flex items-center justify-center">
                        <canvas id="grafikDonutCanvas"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <!-- FRAME 9: Rekap Data Sampah -->
        <section id="bagian-rekap-data" class="space-y-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#18381E]">Rekap Data Sampah :</h2>
                <p class="text-xs text-gray-500 mt-0.5">Catatan Sampah dan Petugas Kokurikuler KOCLEAN.</p>
            </div>

            <div class="max-w-3xl space-y-3">
                <div class="flex flex-wrap items-center justify-end gap-2">
                    <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-1.5">
                        <input type="date" name="tanggal" value="{{ $tanggalFilter }}" onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded-lg bg-white border border-gray-300 text-xs text-gray-700">
                    </form>
                    <button type="button"
                        class="px-3.5 py-1.5 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        + Tambah Kolom
                    </button>
                </div>

                <div class="bg-white border border-gray-300 overflow-x-auto">
                    <table class="w-full text-xs text-center border-collapse">
                        <thead>
                            <tr class="bg-[#18381E] text-white font-bold">
                                <th class="py-2.5 px-3 border border-emerald-900 w-12">No</th>
                                <th class="py-2.5 px-3 border border-emerald-900">TGL</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Residu</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Organik</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Anorganik</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-gray-800">
                            @forelse ($rekapSampah as $i => $item)
                                <tr>
                                    <td class="py-2.5 px-3 border border-gray-200 font-semibold">{{ $i + 1 }}</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/y') }}</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $item->residu ?? 0 }} grm</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $item->organik ?? 0 }} grm</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $item->anorganik ?? 0 }} grm</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-5 text-gray-400">Belum ada data rekap sampah.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- FRAME 10: Rekap Hari ini -->
        <section id="bagian-rekap-hari-ini" class="space-y-6">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#18381E]">Rekap Hari ini :</h2>

            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-gray-800">Kebersihan</h3>
                    <button type="button"
                        class="px-3 py-1 rounded bg-[#16A34A] hover:bg-[#15803D] text-white text-[11px] font-bold transition cursor-pointer">
                        + Tambah
                    </button>
                </div>

                <div class="bg-white border border-gray-300 overflow-x-auto">
                    <table class="w-full text-xs text-center border-collapse">
                        <thead>
                            <tr class="bg-[#18381E] text-white font-bold">
                                <th class="py-2.5 px-3 border border-emerald-900 w-12">No</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Nama</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Rombel</th>
                                <th class="py-2.5 px-3 border border-emerald-900 w-24">Konfirmasi</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Kegiatan yang dilakukan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-gray-800">
                            @forelse ($rekapKebersihan as $i => $keb)
                                <tr>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $i + 1 }}</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $keb->nama ?? '-' }}</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $keb->rombel ?? '-' }}</td>
                                    <td class="py-2.5 px-3 border border-gray-200">
                                        @if (!empty($keb->konfirmasi))
                                            <span class="inline-flex items-center justify-center w-5 h-5 rounded border border-gray-500 text-emerald-700 font-bold">&#10003;</span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-5 h-5 rounded border border-gray-400 text-gray-400">&minus;</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 border border-gray-200 text-left">{{ $keb->kegiatan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-gray-400">Belum ada data kebersihan hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-2 max-w-3xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-gray-800">Jaga piket</h3>
                    <button type="button"
                        class="px-3 py-1 rounded bg-[#16A34A] hover:bg-[#15803D] text-white text-[11px] font-bold transition cursor-pointer">
                        + Tambah
                    </button>
                </div>

                <div class="bg-white border border-gray-300 overflow-x-auto">
                    <table class="w-full text-xs text-center border-collapse">
                        <thead>
                            <tr class="bg-[#18381E] text-white font-bold">
                                <th class="py-2.5 px-3 border border-emerald-900 w-12">No</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Nama Petugas</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Rombel</th>
                                <th class="py-2.5 px-3 border border-emerald-900">Bertugas di daerah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-gray-800">
                            @forelse ($rekapJagaPiket as $i => $jaga)
                                <tr>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $i + 1 }}</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $jaga->nama_petugas ?? '-' }}</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $jaga->rombel ?? '-' }}</td>
                                    <td class="py-2.5 px-3 border border-gray-200">{{ $jaga->daerah ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-gray-400">Belum ada data jaga piket hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

    <footer class="w-full bg-[#FBF2E3] py-2.5 px-4 text-center text-xs font-semibold text-[#5A5247] border-t border-amber-100">
        Bersama Wujudkan Sekolah Yang Bersih Dan Nyaman
    </footer>

    <script>
        const mingguan = @json($mingguan);
        const labels = Object.keys(mingguan);

        new Chart(document.getElementById('grafikMingguanCanvas'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Residu',
                        data: labels.map(k => mingguan[k].residu ?? 0),
                        backgroundColor: '#18381E',
                        barThickness: 10
                    },
                    {
                        label: 'Organik',
                        data: labels.map(k => mingguan[k].organik ?? 0),
                        backgroundColor: '#22C55E',
                        barThickness: 10
                    },
                    {
                        label: 'Anorganik',
                        data: labels.map(k => mingguan[k].anorganik ?? 0),
                        backgroundColor: '#86EFAC',
                        barThickness: 10
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#F1F5F9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('grafikDonutCanvas'), {
            type: 'doughnut',
            data: {
                labels: ['Anorganik', 'Organik', 'Residu'],
                datasets: [{
                    data: [{{ $totalAnorganik }}, {{ $totalOrganik }}, {{ $totalResidu }}],
                    backgroundColor: ['#86EFAC', '#22C55E', '#18381E'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '58%',
                plugins: {
                    legend: {
                        position: 'left',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 8,
                            font: { size: 11 }
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>