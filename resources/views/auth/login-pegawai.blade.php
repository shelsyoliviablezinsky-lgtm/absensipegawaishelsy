<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pegawai - Sistem Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center antialiased">

    <div class="bg-white p-8 md:p-10 rounded-3xl shadow-xl w-full max-w-md mx-4 border border-gray-100 transition-all duration-300 hover:shadow-2xl">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-green-50 text-green-600 rounded-2xl mb-4 text-4xl shadow-inner">
                👤
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-tight">
                Portal Pegawai
            </h1>
            <p class="text-sm text-gray-500 mt-2">
                Silakan masuk dengan NIP untuk mengelola absensi.
            </p>
        </div>

        <form method="POST" action="{{ route('login.pegawai.post') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs uppercase tracking-wider font-bold text-gray-600 mb-2">
                    Nomor Induk Pegawai (NIP)
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        🪪
                    </span>
                    <input type="text" 
                           name="nip"
                           value="{{ old('nip') }}"
                           placeholder="Contoh: 19940321XXXXXX" 
                           required
                           class="w-full pl-11 pr-4 py-3.5 rounded-xl border @error('nip') border-red-500 @else border-gray-300 @enderror text-gray-700 placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-100 transition duration-200 text-sm">
                </div>
                @error('nip')
                    <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="text-xs uppercase tracking-wider font-bold text-gray-600">
                        Kata Sandi
                    </label>
                    <a href="#" class="text-xs font-semibold text-green-600 hover:text-green-700 transition">
                        Lupa Password?
                    </a>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        🔒
                    </span>
                    <input type="password" 
                           name="password"
                           placeholder="••••••••" 
                           required
                           class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-gray-300 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-100 transition duration-200 text-sm">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" 
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 px-4 rounded-xl transition duration-300 shadow-lg shadow-green-100 active:scale-[0.98] focus:outline-none focus:ring-4 focus:ring-green-200">
                    Masuk Sekarang
                </button>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center flex justify-between items-center text-xs text-gray-500">
            <a href="{{ route('welcome') }}" class="hover:text-green-600 transition flex items-center gap-1 font-medium">
                ← Beranda
            </a>
            <span>v1.0.0</span>
        </div>

    </div>

</body>
</html>