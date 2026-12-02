<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - KOCLEAN Kokurikuler</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
<body class="min-h-screen bg-[#F2F7F2] flex flex-col justify-between text-gray-900 antialiased">

    <main class="flex-1 flex items-center justify-center px-4 sm:px-8 py-6">
        <div class="w-full max-w-[400px] bg-[#FAFDF9] rounded-[34px] shadow-[0_12px_28px_rgba(0,0,0,0.08)] border border-white px-6 py-7">
            <div class="flex flex-col items-center text-center mb-5">
                <img src="{{ asset('images/logo koclean.png') }}" alt="Logo KOCLEAN" class="w-16 h-16 object-contain mb-2">
                <h1 class="text-2xl font-extrabold text-[#18381E]">Daftar Akun Petugas</h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Gunakan email aktif kamu untuk mendaftar</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-red-100 border border-red-300 text-red-700 text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ \Illuminate\Support\Facades\Route::has('register.post') ? route('register.post') : route('register') }}" method="POST" class="space-y-3.5">
                @csrf

                <div>
                    <label for="username" class="block text-xs font-bold text-[#146C2E] mb-1 ml-1">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}"
                        placeholder="Masukkan username" required autofocus
                        class="w-full px-4 py-2.5 rounded-full bg-[#ECEEEF] border border-gray-200 text-xs font-medium text-gray-800 placeholder-gray-400 shadow-inner focus:outline-none focus:ring-2 focus:ring-[#18381E]/40 focus:bg-white transition">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-[#146C2E] mb-1 ml-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        placeholder="nama@gmail.com" required
                        class="w-full px-4 py-2.5 rounded-full bg-[#ECEEEF] border border-gray-200 text-xs font-medium text-gray-800 placeholder-gray-400 shadow-inner focus:outline-none focus:ring-2 focus:ring-[#18381E]/40 focus:bg-white transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-[#146C2E] mb-1 ml-1">Password</label>
                    <input id="password" type="password" name="password"
                        placeholder="Minimal 6 karakter" required
                        class="w-full px-4 py-2.5 rounded-full bg-[#ECEEEF] border border-gray-200 text-xs font-medium text-gray-800 placeholder-gray-400 shadow-inner focus:outline-none focus:ring-2 focus:ring-[#18381E]/40 focus:bg-white transition">
                </div>

                <div class="pt-2 flex justify-center">
                    <button type="submit"
                        class="w-44 py-2.5 rounded-full bg-[#18381E] hover:bg-[#0f2614] text-white text-xs font-bold shadow-md transition cursor-pointer">
                        Daftar Sekarang
                    </button>
                </div>

                <p class="text-[11px] text-gray-500 text-center pt-2">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-[#1D4ED8] font-bold hover:underline">
                        Login di sini
                    </a>
                </p>
            </form>
        </div>
    </main>

    <footer class="w-full bg-[#FBF2E3] py-2.5 px-4 text-center text-[11px] font-bold text-gray-800 border-t border-amber-100">
        Hak Cipta Rayyan Raina Azura Yusup © 2026