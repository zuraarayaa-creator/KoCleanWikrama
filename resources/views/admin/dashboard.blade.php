@extends('layouts.admin')

@section('title', 'Dashboard Admin - KOCLEAN')

@section('content')
<div class="max-w-5xl w-full mx-auto px-8 pt-14 pb-6 flex-grow flex flex-col justify-between">
    
    <!-- Teks Sambutan -->
    <div class="space-y-4">
        <h1 class="text-2xl md:text-3xl font-extrabold text-[#154720] leading-snug">
            Selamat Datang di Dashboard <br> Admin!
        </h1>

        <p class="text-gray-700 text-sm md:text-base leading-relaxed max-w-2xl">
            Melalui dashboard ini, Anda dapat memantau perkembangan, melihat keaktifan, serta mengevaluasi kegiatan kebersihan siswa di lingkungan sekolah.
        </p>

        <p class="text-xs text-gray-400 pt-6">
            © 2026 KOCLEAN - SMK Wikrama Kota Bogor. Dibuat Oleh Rayyan Raina A.Y.
        </p>
    </div>

    <!-- 3 Logo Samar Sejajar di Bagian Bawah -->
    <div class="flex items-center justify-center gap-6 pt-16 pb-2 opacity-50">
        <img src="{{ asset('images/smk-bisa-hebat.png') }}" alt="SMK Bisa Hebat" class="h-14 object-contain">
        <img src="{{ asset('images/logo-wikrama.png') }}" alt="SMK Wikrama Bogor" class="h-16 object-contain">
        <img src="{{ asset('images/imagess.jpg') }}" alt="Tut Wuri Handayani" class="h-14 object-contain">
    </div>

</div>
@endsection