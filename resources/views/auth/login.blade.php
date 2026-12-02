<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KOCLEAN Kokurikuler</title>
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
        <div class="w-full max-w-5xl grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-10 items-center justify-items-center">

            <!-- Kartu Kiri: Branding KOCLEAN Besar -->
            <div class="w-full max-w-[440px] md:col-span-7 bg-[#F7FBF6] rounded-[36px] shadow-[0_12px_30px_rgba(0,0,0,0.07)] border border-white/80 px-6 sm:px-8 pt-4 pb-6 flex flex-col justify-between min-h-[560px]">
                <div class="flex justify-center">
                    <img src="{{ asset('images/smk-bisa-hebat.png') }}" alt="SMK Bisa Hebat"
                        class="h-12 sm:h-14 w-auto object-contain">
                </div>

                <div class="flex flex-col items-center text-center my-auto py-3">
                    <img src="{{ asset('images/logo koclean.png') }}" alt="Logo KOCLEAN"
                        class="w-48 h-48 sm:w-56 sm:h-56 object-contain mb-3 drop-shadow-xs">

                    <h1 class="text-[40px] sm:text-[46px] font-black leading-none tracking-tight text-[#146C2E]">
                        KOCLEAN
                    </h1>
                    <p class="text-xs sm:text-sm font-extrabold tracking-[0.34em] text-[#146C2E] mt-2 uppercase">
                        KOKURIKULER
                    </p>
                </div>

                <div class="w-full flex items-end justify-between gap-3 pt-2">
                    <p class="text-[11px] sm:text-xs leading-snug font-bold text-[#18381E] max-w-[290px]">
                        tempat untuk mengatur jadwal, tugas kebersihan, dan laporan kegiatan kokurikuler di sekolah SMK Wikrama Bogor.
                    </p>
                    <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor"
                        class="w-11 h-11 sm:w-12 sm:h-12 object-contain shrink-0">
                </div>
            </div>

            <!-- Kartu Kanan: Form Login Ringkas -->
            <div class="w-full max-w-[345px] md:col-span-5 bg-[#FAFDF9] rounded-[34px] shadow-[0_12px_28px_rgba(0,0,0,0.08)] border border-white px-6 py-7">
                <h2 class="text-[28px] font-extrabold text-[#3B0B0B] text-center mb-5 tracking-tight">
                    Login
                </h2>

                @if ($errors->any())
                    <div class="mb-4 px-3.5 py-2 rounded-xl bg-red-100 border border-red-300 text-red-700 text-xs font-semibold">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ \Illuminate\Support\Facades\Route::has('login.post') ? route('login.post') : route('login') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="username" class="block text-xs font-bold text-[#146C2E] mb-1.5 ml-1">
                            Username atau Email
                        </label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}"
                            placeholder="Enter Your Username or Email" required autofocus
                            class="w-full px-4 py-2.5 rounded-full bg-[#ECEEEF] border border-gray-200 text-xs font-medium text-gray-800 placeholder-gray-400 shadow-inner focus:outline-none focus:ring-2 focus:ring-[#18381E]/40 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-[#146C2E] mb-1.5 ml-1">
                            Password
                        </label>
                        <input id="password" type="password" name="password"
                            placeholder="Enter Your Password" required
                            class="w-full px-4 py-2.5 rounded-full bg-[#ECEEEF] border border-gray-200 text-xs font-medium text-gray-800 placeholder-gray-400 shadow-inner focus:outline-none focus:ring-2 focus:ring-[#18381E]/40 focus:bg-white transition">

                        <div class="text-right mt-1.5 pr-1">
                            @if (\Illuminate\Support\Facades\Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[11px] text-gray-400 hover:text-gray-600 underline">
                                    Forgot Password?
                                </a>
                            @else
                                <span class="text-[11px] text-gray-400 underline cursor-default">
                                    Forgot Password?
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-1 flex justify-center">
                        <button type="submit"
                            class="w-40 py-2.5 rounded-full bg-[#18381E] hover:bg-[#0f2614] active:scale-[0.99] text-white text-xs font-bold shadow-md transition cursor-pointer">
                            Login
                        </button>
                    </div>

                    <p class="text-[11px] text-gray-500 text-center pt-1.5 leading-relaxed">
                        Don't have an account?<br>
                        @if (\Illuminate\Support\Facades\Route::has('register'))
                            <a href="{{ route('register') }}" class="text-[#1D4ED8] font-bold hover:underline">
                                Register Now
                            </a>
                        @else
                            <span class="text-[#1D4ED8] font-bold">Register Now</span>
                        @endif
                    </p>
                </form>
            </div>

        </div>
    </main>

    <footer class="w-full bg-[#FBF2E3] py-2.5 px-4 text-center text-[11px] font-bold text-gray-800 border-t border-amber-100">
        Hak Cipta Rayyan Raina Azura Yusup © 2026
    </footer>

</body>
</html>