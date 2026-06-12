<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Absensi Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            scroll-behavior: smooth;
        }
        .hero-bg {
            background: linear-gradient(135deg, #2563eb, #1e40af);
        }
    </style>
</head>
<body class="bg-gray-100 antialiased">

<nav class="bg-white shadow-lg fixed w-full z-50">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center py-4 md:h-20 gap-4 md:gap-0">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-blue-700 tracking-wide">
                    ABSENSI PEGAWAI
                </h1>
            </div>

            <div class="hidden md:flex space-x-8 font-medium text-gray-600">
                <a href="#home" class="hover:text-blue-600 transition duration-300">Home</a>
                <a href="#fitur" class="hover:text-blue-600 transition duration-300">Fitur</a>
                <a href="#tentang" class="hover:text-blue-600 transition duration-300">Tentang</a>
                <a href="#kontak" class="hover:text-blue-600 transition duration-300">Kontak</a>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('login.admin') }}"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition duration-300 shadow-md text-sm font-semibold">
                    Admin
                </a>
                <a href="{{ route('login.pegawai') }}"
                    class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition duration-300 shadow-md text-sm font-semibold">
                    Pegawai
                </a>
            </div>
        </div>
    </div>
</nav>

<section id="home" class="hero-bg min-h-screen flex items-center pt-24 md:pt-0">
    <div class="container mx-auto px-6 py-12 md:py-0">
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <div class="text-white text-center md:text-left">
                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    Sistem Absensi Pegawai Modern
                </h1>
                <p class="text-lg md:text-xl mb-8 text-blue-100">
                    Kelola kehadiran, izin, dan laporan pegawai secara cepat, aman, dan real-time.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('login.admin') }}"
                        class="bg-white text-blue-700 px-8 py-4 rounded-xl font-bold shadow-lg hover:bg-gray-100 transition duration-300 text-center">
                        Login Admin
                    </a>
                    <a href="{{ route('login.pegawai') }}"
                        class="bg-green-500 text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:bg-green-600 transition duration-300 text-center">
                        Login Pegawai
                    </a>
                </div>
            </div>
            <div class="flex justify-center">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                     alt="Illustration" 
                     class="w-full max-w-xs md:max-w-md animate-bounce" 
                     style="animation-duration: 3s;">
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="bg-blue-50 p-6 md:p-8 rounded-2xl shadow-sm border border-blue-100">
                <h2 class="text-3xl md:text-5xl font-bold text-blue-700 mb-2">500+</h2>
                <p class="text-gray-600 text-sm md:text-base font-medium">Pegawai Aktif</p>
            </div>
            <div class="bg-green-50 p-6 md:p-8 rounded-2xl shadow-sm border border-green-100">
                <h2 class="text-3xl md:text-5xl font-bold text-green-700 mb-2">98%</h2>
                <p class="text-gray-600 text-sm md:text-base font-medium">Tingkat Kehadiran</p>
            </div>
            <div class="bg-yellow-50 p-6 md:p-8 rounded-2xl shadow-sm border border-yellow-100">
                <h2 class="text-3xl md:text-5xl font-bold text-yellow-600 mb-2">24/7</h2>
                <p class="text-gray-600 text-sm md:text-base font-medium">Akses Sistem</p>
            </div>
            <div class="bg-red-50 p-6 md:p-8 rounded-2xl shadow-sm border border-red-100">
                <h2 class="text-3xl md:text-5xl font-bold text-red-600 mb-2">100%</h2>
                <p class="text-gray-600 text-sm md:text-base font-medium">Data Aman</p>
            </div>
        </div>
    </div>
</section>

<section id="fitur" class="py-20 bg-gray-100">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-bold text-center mb-14 text-gray-800">
            Fitur Utama Aplikasi
        </h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition duration-300">
                <div class="text-5xl mb-4">📅</div>
                <h3 class="font-bold text-xl mb-3 text-gray-800">Absensi Harian</h3>
                <p class="text-gray-600 leading-relaxed">
                    Mencatat kehadiran masuk dan pulang secara otomatis dan akurat.
                </p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition duration-300">
                <div class="text-5xl mb-4">📝</div>
                <h3 class="font-bold text-xl mb-3 text-gray-800">Pengajuan Izin</h3>
                <p class="text-gray-600 leading-relaxed">
                    Pegawai dapat mengajukan izin atau cuti langsung secara online melalui sistem.
                </p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition duration-300">
                <div class="text-5xl mb-4">📊</div>
                <h3 class="font-bold text-xl mb-3 text-gray-800">Laporan Lengkap</h3>
                <p class="text-gray-600 leading-relaxed">
                    Rekap data absensi berkala baik harian, bulanan, hingga tahunan dengan mudah.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="flex justify-center order-2 md:order-1">
                <img src="https://cdn-icons-png.flaticon.com/512/4140/4140048.png" 
                     alt="About Illustration" 
                     class="w-full max-w-xs md:max-w-md">
            </div>
            <div class="order-1 md:order-2 text-center md:text-left">
                <h2 class="text-3xl md:text-4xl font-bold mb-6 text-gray-800">
                    Tentang Sistem
                </h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Sistem Absensi Pegawai merupakan aplikasi berbasis web yang dirancang khusus untuk membantu perusahaan maupun instansi dalam mengelola data kehadiran pegawai secara digital, cepat, dan efisien.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="bg-blue-700 text-white py-16">
    <div class="container mx-auto text-center px-6">
        <h2 class="text-3xl md:text-5xl font-bold mb-4">
            Mulai Menggunakan Sistem
        </h2>
        <p class="mb-8 text-lg text-blue-100">
            Kelola efisiensi dan rekap absensi pegawai dengan jauh lebih mudah.
        </p>
        <a href="{{ route('login.admin') }}"
           class="inline-block bg-white text-blue-700 px-10 py-4 rounded-xl font-bold shadow-lg hover:bg-gray-100 transition duration-300">
            Masuk Sekarang
        </a>
    </div>
</section>

<footer id="kontak" class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4 tracking-wide">Sistem Absensi</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Solusi modern terbaik untuk efisiensi pengelolaan data absensi pegawai Anda.
                </p>
            </div>
            <div>
                <h3 class="font-bold mb-4 tracking-wide">Menu Utama</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#home" class="hover:text-white transition">Home</a></li>
                    <li><a href="#fitur" class="hover:text-white transition">Fitur</a></li>
                    <li><a href="#tentang" class="hover:text-white transition">Tentang</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold mb-4 tracking-wide">Hubungi Kami</h3>
                <p class="text-gray-400 text-sm mb-1">Email: admin@absensi.com</p>
                <p class="text-gray-400 text-sm">Telp: 0812-3456-7890</p>
            </div>
        </div>
        <hr class="my-8 border-gray-800">
        <div class="text-center text-gray-500 text-sm">
            © 2026 Sistem Absensi Pegawai | Laravel 13
        </div>
    </div>
</footer>

</body>
</html>