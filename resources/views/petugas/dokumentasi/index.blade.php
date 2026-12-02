@extends('layouts.petugas')

@section('title', 'Dokumentasi Hari Ini - KOCLEAN')

@section('content')
<div class="max-w-6xl w-full mx-auto px-6 md:px-10 py-10">

    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-extrabold text-[#154720]">Dokumentasi Hari Ini :</h1>
        <p class="text-xs md:text-sm text-gray-500 mt-1">Foto dan Log kegiatan Sekolah SMK Wikrama Bogor</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- PANEL KIRI: LOG KEGIATAN & PENCARIAN -->
        <div class="lg:col-span-4 lg:border-r lg:border-gray-300 lg:pr-8">
            <h2 class="text-sm font-extrabold text-gray-900 mb-3">Log kegiatan :</h2>

            <div class="bg-white rounded-3xl border border-gray-200 shadow-md p-5 space-y-4">
                <form action="{{ route('petugas.dokumentasi.index') }}" method="GET" class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari rombel, tanggal, atau lokasi..."
                        class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-300 text-xs font-medium text-gray-700 shadow-inner focus:outline-none focus:ring-2 focus:ring-[#154720]">
                </form>

                @if ($search)
                    <div class="flex items-center justify-between text-[11px] px-1">
                        <span class="text-gray-500">Hasil: <strong>"{{ $search }}"</strong></span>
                        <a href="{{ route('petugas.dokumentasi.index') }}" class="text-red-600 font-bold underline">Reset</a>
                    </div>
                @endif

                <div class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
                    @forelse ($dokumentasis as $index => $dok)
                        <div onclick="sorotKartu('card-dok-{{ $dok->id_dokumentasi }}')"
                            class="cursor-pointer bg-white hover:bg-green-50/70 rounded-2xl border border-gray-300 p-3.5 shadow-sm transition">
                            <p class="text-xs font-extrabold text-gray-900">{{ $index + 1 }}.</p>
                            <p class="text-xs font-bold text-gray-800 mt-0.5 leading-relaxed">
                                {{ $dok->created_at ? $dok->created_at->format('H:i') : '08:00' }} -
                                {{ $dok->rombel->nama_rombel ?? 'Umum' }} -
                                {{ \Carbon\Carbon::parse($dok->tanggal)->translatedFormat('d M') }}
                                <span class="block font-semibold text-gray-600">
                                    ({{ $dok->catatan_deskripsi ?: ($dok->judul_kegiatan ?? 'Area Lingkungan Sekolah') }})
                                </span>
                            </p>
                        </div>
                    @empty
                        <p class="text-center text-xs text-gray-400 py-6">Belum ada log kegiatan yang tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- PANEL KANAN: GALERI KARTU FOTO + FITUR ZOOM -->
        <div class="lg:col-span-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                @forelse ($dokumentasis as $dok)
                    <div id="card-dok-{{ $dok->id_dokumentasi }}"
                        class="bg-white rounded-3xl border border-gray-300 p-3.5 shadow-sm hover:shadow-md transition flex flex-col justify-between">

                        <div onclick="bukaZoom('{{ asset('storage/' . $dok->foto_path) }}', '{{ $dok->rombel->nama_rombel ?? 'Umum' }} • {{ \Carbon\Carbon::parse($dok->tanggal)->format('d - m - y') }}', @js($dok->catatan_deskripsi ?: $dok->judul_kegiatan))"
                            class="relative group cursor-pointer rounded-2xl overflow-hidden aspect-[4/5] bg-gray-100 border border-gray-200">
                            <img src="{{ asset('storage/' . $dok->foto_path) }}" alt="Dokumentasi Kebersihan"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                            <div class="absolute inset-0 bg-blue-900/20 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <span class="bg-[#5B8DEF] text-white text-[11px] font-extrabold tracking-wider px-4 py-1.5 rounded-lg shadow-md">
                                    ZOOM
                                </span>
                            </div>
                        </div>

                        <div class="mt-3 px-1 text-[11px] font-extrabold text-gray-900 leading-snug">
                            <p>{{ $dok->created_at ? $dok->created_at->format('H:i') : '08:00' }}</p>
                            <p>{{ $dok->rombel->nama_rombel ?? 'Umum' }}</p>
                            <p>{{ \Carbon\Carbon::parse($dok->tanggal)->format('d - m - y') }}</p>
                            <p class="font-bold text-gray-600 mt-0.5 line-clamp-2">
                                ({{ $dok->catatan_deskripsi ?: ($dok->judul_kegiatan ?? 'Kegiatan Kebersihan') }})
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-3xl border border-gray-200 p-10 text-center text-gray-400 text-sm">
                        Belum ada foto dokumentasi yang diunggah oleh Admin.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<!-- MODAL LIGHTBOX ZOOM FOTO -->
<div id="modalZoom" onclick="tutupZoom()" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50 p-4">
    <div onclick="event.stopPropagation()" class="bg-white rounded-3xl max-w-2xl w-full p-4 shadow-2xl relative">
        <button type="button" onclick="tutupZoom()"
            class="absolute -top-3 -right-3 w-9 h-9 rounded-full bg-[#561C1C] text-white font-bold shadow-lg flex items-center justify-center hover:scale-105 transition">
            ✕
        </button>
        <img id="zoomImg" src="" alt="Zoom Dokumentasi" class="w-full max-h-[75vh] object-contain rounded-2xl bg-gray-100">
        <div class="mt-3 px-2 flex flex-wrap items-center justify-between gap-2">
            <p id="zoomMeta" class="text-xs font-extrabold text-[#154720]"></p>
            <p id="zoomCatatan" class="text-xs text-gray-600 font-medium"></p>
        </div>
    </div>
</div>

<script>
    function bukaZoom(src, meta, catatan) {
        document.getElementById('zoomImg').src = src;
        document.getElementById('zoomMeta').textContent = meta;
        document.getElementById('zoomCatatan').textContent = catatan || '';
        const modal = document.getElementById('modalZoom');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupZoom() {
        const modal = document.getElementById('modalZoom');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function sorotKartu(id) {
        const el = document.getElementById(id);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.classList.add('ring-4', 'ring-[#23C55E]');
            setTimeout(() => el.classList.remove('ring-4', 'ring-[#23C55E]'), 1500);
        }
    }
</script>
@endsection