<x-guest-layout>
    <div class="flex min-h-screen bg-white">
        {{-- SISI KIRI: Background & Informasi (Sembunyi di HP) --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-900 via-blue-700 to-blue-600 items-center justify-center p-12 relative overflow-hidden">
            {{-- Dekorasi Pattern (Opsional) --}}
            <svg class="absolute opacity-10 w-full h-full" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path fill="#FFFFFF" d="M44.7,-76.4C58.1,-69.2,69.2,-57.1,76.5,-43.5C83.8,-29.8,87.3,-14.9,86.4,-0.5C85.5,13.9,80.1,27.7,72.4,40.7C64.7,53.7,54.7,65.8,42,73.5C29.3,81.2,14.6,84.4,-0.4,85.2C-15.4,85.9,-30.8,84.2,-44.6,77.3C-58.4,70.5,-70.6,58.5,-78.2,44.4C-85.8,30.3,-88.9,14.1,-87.3,-1.7C-85.6,-17.5,-79.3,-32.8,-69.7,-45.7C-60,-58.5,-47.1,-68.9,-33.3,-75.8C-19.5,-82.7,-9.7,-86.1,2.5,-90.4C14.7,-94.7,29.4,-99.9,44.7,-76.4Z" transform="translate(100 100)" />
            </svg>

            <div class="relative z-10 text-center">
                <img src="{{ asset('images/logo-ki-kalsel.png') }}" class="w-32 h-32 mx-auto mb-6 drop-shadow-2xl" alt="Logo KI">
                <h2 class="text-4xl font-extrabold text-white leading-tight uppercase tracking-widest">
                    Selamat Datang <br> Admin Manajemen
                </h2>
                <div class="mt-6 h-1 w-24 bg-red-500 mx-auto rounded-full"></div>
                <p class="mt-6 text-blue-100 text-lg font-medium italic">
                    "Komisi Informasi Provinsi Kalimantan Selatan"
                </p>
            </div>
            
            {{-- Watermark Bawah --}}
            <div class="absolute bottom-8 text-blue-200 text-xs">
                &copy; {{ date('Y') }} SIMKI - Sistem Informasi Komisi Informasi
            </div>
        </div>

        {{-- SISI KANAN: Form Login --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 bg-gray-50">
            <div class="w-full max-w-md">
                {{-- Logo Muncul Hanya di Mobile --}}
                <div class="lg:hidden text-center mb-8">
                    <img src="{{ asset('images/logo-ki-kalsel.png') }}" class="w-20 h-20 mx-auto mb-4" alt="Logo KI">
                    <h1 class="text-2xl font-bold text-gray-800 uppercase">Admin Panel</h1>
                </div>

                <div class="mb-10">
                    <h3 class="text-3xl font-bold text-gray-900">Login</h3>
                    <p class="text-gray-500 mt-2 text-sm font-medium">Silakan masuk menggunakan akun terdaftar Anda.</p>
                </div>

                {{-- Status Sesi & Error --}}
                <x-auth-session-status class="mb-4" :status="session('status')" />
                <x-input-error :messages="$errors->all()" class="mb-4" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 text-left">Alamat Email</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fa-solid fa-envelope text-lg"></i>
                            </span>
                            <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                                   class="pl-11 block w-full py-3 bg-white border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all sm:text-sm" 
                                   placeholder="Isi Alamat Email">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 text-left">Kata Sandi</label>
                        <div class="relative group border-none">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fa-solid fa-lock text-lg"></i>
                            </span>
                            <input id="password" type="password" name="password" required autocomplete="current-password" 
                                   class="pl-11 block w-full py-3 bg-white border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all sm:text-sm" 
                                   placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                            <span class="ml-2 text-sm text-gray-500 font-medium">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm text-blue-600 hover:text-red-600 font-bold transition-colors" href="{{ route('password.request') }}">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>

                    <div>
                        <button type="submit" class="w-full flex justify-center items-center px-4 py-4 bg-blue-700 border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:bg-blue-800 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all shadow-lg hover:shadow-blue-200">
                            Masuk Ke Sistem <i class="fa-solid fa-circle-arrow-right ml-2 text-lg"></i>
                        </button>
                    </div>
                </form>

                <div class="mt-12 text-center">
                    <a href="/" class="text-sm text-gray-400 hover:text-gray-600 flex items-center justify-center transition">
                        <i class="fa-solid fa-house-chimney mr-2"></i> Kembali ke Website Utama
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>