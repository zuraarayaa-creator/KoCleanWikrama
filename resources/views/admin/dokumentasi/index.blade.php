@extends('layouts.admin')

@section('title', 'Unggah Foto Dokumentasi - KOCLEAN')

@section('content')
<div class="max-w-5xl w-full mx-auto px-6 md:px-10 py-10 space-y-12">

    <!-- Notifikasi Sukses / Error -->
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

    <!-- Header Frame 5 -->
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-[#18381E]">Unggah Foto :</h1>
        <p class="text-xs md:text-sm text-gray-600 mt-1">Dokumentasi Kegiatan Hari Ini</p>
    </div>

    <!-- FORM UPLOAD / EDIT DOKUMENTASI (FRAME 5) -->
    <form id="formDokumentasi" action="{{ route('admin.dokumentasi.store') }}" method="POST" enctype="multipart/form-data"
        class="grid grid-cols-1 md:grid-cols-12 gap-8 items-stretch">
        @csrf
        <input type="hidden" name="_method" id="methodDok" value="POST">
        <input type="hidden" id="editIdDok" value="">

        <!-- Kartu Kiri: Seret Foto Ke Sini -->
        <div class="md:col-span-5 flex justify-center">
            <div id="dropzoneFoto"
                class="w-full max-w-[300px] bg-white rounded-2xl border border-gray-300 shadow-sm p-6 flex flex-col items-center justify-center text-center min-h-[330px] transition hover:border-[#18381E]">
                <input type="file" name="foto" id="inputFoto" accept="image/png,image/jpeg,image/jpg,image/webp" class="hidden" onchange="previewFotoDipilih(this)">

                <div id="previewWrapper" class="hidden w-full mb-4">
                    <img id="previewImg" src="" alt="Preview Foto" class="max-h-44 mx-auto rounded-xl object-cover border border-gray-200">
                </div>

                <div id="placeholderDropzone" class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-gray-900 flex items-center justify-center mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-extrabold text-gray-900">Seret Foto Ke sini</p>
                    <p class="text-[11px] text-gray-500 mt-1 mb-5">Atau Pilih Perangkat mu Sendiri( PNG, JPG)</p>
                </div>

                <button type="button" onclick="document.getElementById('inputFoto').click()"
                    class="w-40 bg-[#18381E] hover:bg-[#0f2614] text-white text-xs font-bold py-2.5 rounded-lg shadow-sm transition">
                    File
                </button>
            </div>
        </div>

        <!-- Kartu Kanan: Tgl Hari Ini, Rombel, Catatan Deskripsi & Tombol Aksi -->
        <div class="md:col-span-7 flex justify-center md:justify-start">
            <div class="w-full max-w-[420px] bg-white rounded-3xl border border-gray-200 shadow-md p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3.5">
                    <div>
                        <label class="block text-xs font-extrabold text-gray-900 mb-1">Tgl Hari Ini :</label>
                        <input type="date" name="tanggal" id="dokTanggal" value="{{ date('Y-m-d') }}" required
                            class="w-full px-3.5 py-2 rounded-lg border border-gray-400 text-xs font-medium text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#154720]">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-gray-900 mb-1">Rombel</label>
                        <select name="id_rombel" id="dokRombel" required
                            class="w-full px-3.5 py-2 rounded-lg border border-gray-400 text-xs font-medium text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-[#154720]">
                            @foreach ($rombels as $r)
                                <option value="{{ $r->id_rombel }}">{{ $r->nama_rombel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-gray-900 mb-1">Catatan Deskripsi:</label>
                        <textarea name="catatan_deskripsi" id="dokDeskripsi" rows="3" placeholder="Opsional.."
                            class="w-full px-3.5 py-2 rounded-lg border border-gray-400 text-xs font-medium text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#154720]"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" onclick="resetFormDok()"
                        class="px-5 py-2 rounded-lg bg-[#561C1C] hover:bg-[#3f1313] text-white text-xs font-bold transition">
                        Hapus
                    </button>
                    <button type="button" onclick="fokusKeDokumentasiPertama()"
                        class="px-5 py-2 rounded-lg bg-[#D9EC4D] hover:bg-[#c5d83b] text-gray-900 text-xs font-bold transition">
                        Edit
                    </button>
                    <button type="submit" id="btnSubmitDok"
                        class="px-6 py-2 rounded-lg bg-[#18381E] hover:bg-[#0f2614] text-white text-xs font-bold shadow-sm transition">
                        Submit
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- HASIL DOKUMENTASI TERUNGGAH -->
    <section id="hasilDokumentasi" class="space-y-5 pt-2">
        <h2 class="text-lg md:text-xl font-extrabold text-[#18381E]">Hasil Dokumentasi Terunggah</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($dokumentasis as $dok)
                @php
                    $rawFoto = trim((string) ($dok->foto_path ?? ''));
                    $cleanPath = preg_replace('#^(public/|storage/)+#', '', ltrim($rawFoto, '/'));
                    $srcFoto = '';

                    if ($cleanPath !== '') {
                        if (file_exists(storage_path('app/public/' . $cleanPath))) {
                            $srcFoto = asset('storage/' . $cleanPath);
                        } elseif (file_exists(public_path($cleanPath))) {
                            $srcFoto = asset($cleanPath);
                        }
                    }

                    $idDok = $dok->getKey();
                    $deskripsiText = $dok->catatan_deskripsi ?? $dok->deskripsi ?? '';
                @endphp

                <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-4 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        @if ($srcFoto !== '')
                            <img src="{{ $srcFoto }}" alt="Dokumentasi {{ $dok->rombel->nama_rombel ?? '' }}"
                                class="w-full h-44 object-cover rounded-2xl bg-gray-100">
                        @else
                            <div class="w-full h-44 rounded-2xl bg-gray-100 border border-dashed border-gray-300 flex items-center justify-center text-xs text-gray-400 text-center px-3">
                                File foto belum ada di storage/app/public
                            </div>
                        @endif

                        <div class="flex items-center justify-between gap-2 pt-1">
                            <span class="text-sm font-extrabold text-gray-900">{{ $dok->rombel->nama_rombel ?? '-' }}</span>
                            <span class="text-xs text-gray-500 font-medium">
                                {{ \Carbon\Carbon::parse($dok->tanggal)->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        <p class="text-xs text-gray-500 leading-relaxed">
                            {{ $deskripsiText ?: 'Tidak ada catatan.' }}
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button type="button"
                            onclick="editDokumentasi({{ $idDok }}, {{ $dok->id_rombel }}, '{{ $dok->tanggal }}', @js($deskripsiText), '{{ $srcFoto }}')"
                            class="px-4 py-1.5 rounded-lg bg-[#D9EC4D] hover:bg-[#c5d83b] text-gray-900 text-xs font-bold transition">
                            Edit
                        </button>

                        <form action="{{ route('admin.dokumentasi.destroy', $idDok) }}" method="POST"
                            onsubmit="return confirm('Hapus dokumentasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 py-1.5 rounded-lg bg-[#561C1C] hover:bg-[#3f1313] text-white text-xs font-bold transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-10 text-center text-xs text-gray-400">
                    Belum ada dokumentasi kebersihan yang terunggah.
                </div>
            @endforelse
        </div>
    </section>

</div>

<script>
    const dropzone = document.getElementById('dropzoneFoto');
    const inputFoto = document.getElementById('inputFoto');

    if (dropzone && inputFoto) {
        ['dragenter', 'dragover'].forEach(evt => {
            dropzone.addEventListener(evt, e => {
                e.preventDefault();
                dropzone.classList.add('border-[#18381E]', 'bg-green-50/40');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            dropzone.addEventListener(evt, e => {
                e.preventDefault();
                dropzone.classList.remove('border-[#18381E]', 'bg-green-50/40');
            });
        });

        dropzone.addEventListener('drop', e => {
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                inputFoto.files = e.dataTransfer.files;
                previewFotoDipilih(inputFoto);
            }
        });
    }

    function previewFotoDipilih(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('previewWrapper').classList.remove('hidden');
                document.getElementById('placeholderDropzone').classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function editDokumentasi(id, idRombel, tanggal, deskripsi, fotoUrl) {
        document.getElementById('formDokumentasi').action = `/admin/dokumentasi/${id}`;
        document.getElementById('methodDok').value = 'PUT';
        document.getElementById('editIdDok').value = id;
        document.getElementById('dokRombel').value = idRombel;
        document.getElementById('dokTanggal').value = tanggal;
        document.getElementById('dokDeskripsi').value = deskripsi || '';
        document.getElementById('btnSubmitDok').textContent = 'Update';

        if (fotoUrl) {
            document.getElementById('previewImg').src = fotoUrl;
            document.getElementById('previewWrapper').classList.remove('hidden');
            document.getElementById('placeholderDropzone').classList.add('hidden');
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetFormDok() {
        const idEdit = document.getElementById('editIdDok').value;
        if (idEdit) {
            if (confirm('Hapus data dokumentasi yang sedang diedit?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/dokumentasi/${idEdit}`;
                form.innerHTML = `@csrf @method('DELETE')`;
                document.body.appendChild(form);
                form.submit();
            }
            return;
        }

        document.getElementById('formDokumentasi').reset();
        document.getElementById('formDokumentasi').action = "{{ route('admin.dokumentasi.store') }}";
        document.getElementById('methodDok').value = 'POST';
        document.getElementById('dokTanggal').value = "{{ date('Y-m-d') }}";
        document.getElementById('btnSubmitDok').textContent = 'Submit';
        document.getElementById('previewWrapper').classList.add('hidden');
        document.getElementById('placeholderDropzone').classList.remove('hidden');
    }

    function fokusKeDokumentasiPertama() {
        document.getElementById('hasilDokumentasi')?.scrollIntoView({ behavior: 'smooth' });
    }
</script>
@endsection