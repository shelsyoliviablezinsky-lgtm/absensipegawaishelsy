<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin & Petugas - Sistem Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center antialiased">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md mx-4 transition-all duration-300 hover:shadow-2xl">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-full mb-4 text-3xl font-bold">
                🔐
            </div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Login Internal</h1>
            <p class="text-sm text-gray-500 mt-1">Khusus Admin & Petugas Sistem</p>
        </div>

        <form method="POST" action="{{ route('login.admin.post') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                <input type="text" 
                       name="username"
                       value="{{ old('username') }}"
                       placeholder="Masukkan username Anda" 
                       required
                       class="w-full px-4 py-3 rounded-xl border @error('username') border-red-500 @else border-gray-300 @enderror text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition duration-200">
                
                @error('username')
                    <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="text-sm font-semibold text-gray-700">Kata Sandi</label>
                    <a href="#" class="text-xs text-blue-600 hover:underline">Lupa Password?</a>
                </div>
                <input type="password" 
                       name="password"
                       placeholder="••••••••" 
                       required
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition duration-200">
            </div>

            <div class="pt-2">
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition duration-300 shadow-lg shadow-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Masuk ke Dashboard
                </button>
            </div>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('welcome') }}" class="text-sm text-gray-500 hover:text-blue-600 transition inline-flex items-center gap-1">
                ← Kembali ke Beranda
            </a>
        </div>

    </div>

</body>
</html>