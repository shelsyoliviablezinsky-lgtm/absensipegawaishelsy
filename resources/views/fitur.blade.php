<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Aplikasi Absensi Pegawai</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        body{
            font-family:'Poppins',sans-serif;
            background:#f5f7fb;
        }

        .gradient-text{
            background:linear-gradient(to right,#16a34a,#15803d);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .card-hover{
            transition:0.3s;
        }

        .card-hover:hover{
            transform:translateY(-10px);
        }

    </style>

</head>

<body>

<!-- HEADER -->
<header class="bg-gradient-to-r from-[#042f2e] via-[#052e2b] to-[#031f1d] shadow-lg">

    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

        <!-- LOGO -->
        <div class="flex items-center gap-4">

            <div class="w-16 h-16 rounded-3xl bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white text-3xl shadow-xl">
                👆
            </div>

            <div>

                <h1 class="text-4xl font-extrabold text-white">
                    PresensiPegawai
                </h1>

                <p class="text-slate-300">
                    Sistem Absensi Pegawai Modern
                </p>

            </div>

        </div>

        <!-- MENU -->
        <div class="hidden lg:flex items-center gap-8 text-white text-lg">

            <a href="/" class="hover:text-green-400 transition">
                Home
            </a>

            <a href="/tentang" class="hover:text-green-400 transition">
                Tentang
            </a>

            <a href="/fitur" class="bg-green-600 px-6 py-3 rounded-2xl shadow-lg">
                Fitur
            </a>

            <a href="#" class="hover:text-green-400 transition">
                Cara Kerja
            </a>

            <a href="#" class="hover:text-green-400 transition">
                Kontak
            </a>

        </div>

        <!-- BUTTON -->
        <div class="flex gap-4">

            <a href="/dashboard"
               class="bg-blue-500 hover:bg-blue-600 transition text-white px-6 py-3 rounded-2xl font-bold shadow-lg">

                👨‍💼 Login User

            </a>

            <a href="/login-pegawai"
               class="bg-yellow-400 hover:bg-yellow-500 transition text-black px-6 py-3 rounded-2xl font-bold shadow-lg">

                👤 Login Pegawai

            </a>

        </div>

    </div>

</header>

<!-- TITLE -->
<section class="max-w-7xl mx-auto px-6 py-20 text-center">

    <h1 class="text-6xl font-extrabold text-slate-900 leading-tight">

        Fitur Aplikasi
        <span class="gradient-text block">
            Absensi Pegawai Modern
        </span>

    </h1>

    <p class="text-slate-500 text-2xl mt-8 max-w-4xl mx-auto">

        Aplikasi absensi pegawai dilengkapi dengan berbagai fitur modern
        untuk mempermudah pengelolaan kehadiran pegawai secara digital,
        cepat, aman dan realtime.

    </p>

    <div class="w-40 h-2 bg-green-600 rounded-full mx-auto mt-8"></div>

</section>

<!-- FITUR -->
<section class="max-w-7xl mx-auto px-6 pb-20">

    <div class="grid lg:grid-cols-3 md:grid-cols-2 gap-8">

        <!-- CARD -->
        <div class="bg-white rounded-[30px] shadow-xl p-10 card-hover border">

            <div class="w-20 h-20 rounded-3xl bg-green-100 flex items-center justify-center text-5xl">
                ⏰
            </div>

            <h2 class="text-3xl font-bold text-slate-800 mt-8">
                Absensi Masuk & Keluar
            </h2>

            <p class="text-slate-500 text-xl mt-5 leading-relaxed">
                Pegawai dapat melakukan absensi masuk dan keluar secara realtime dengan mudah dan cepat.
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-[30px] shadow-xl p-10 card-hover border">

            <div class="w-20 h-20 rounded-3xl bg-blue-100 flex items-center justify-center text-5xl">
                📅
            </div>

            <h2 class="text-3xl font-bold text-slate-800 mt-8">
                Jadwal Kerja
            </h2>

            <p class="text-slate-500 text-xl mt-5 leading-relaxed">
                Kelola jadwal kerja pegawai secara fleksibel sesuai kebutuhan kantor dan perusahaan.
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-[30px] shadow-xl p-10 card-hover border">

            <div class="w-20 h-20 rounded-3xl bg-indigo-100 flex items-center justify-center text-5xl">
                👨‍💼
            </div>

            <h2 class="text-3xl font-bold text-slate-800 mt-8">
                Data Pegawai
            </h2>

            <p class="text-slate-500 text-xl mt-5 leading-relaxed">
                Kelola data pegawai lengkap mulai dari nama, jabatan, divisi hingga riwayat kehadiran.
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-[30px] shadow-xl p-10 card-hover border">

            <div class="w-20 h-20 rounded-3xl bg-yellow-100 flex items-center justify-center text-5xl">
                📊
            </div>

            <h2 class="text-3xl font-bold text-slate-800 mt-8">
                Laporan Kehadiran
            </h2>

            <p class="text-slate-500 text-xl mt-5 leading-relaxed">
                Laporan absensi otomatis harian, mingguan dan bulanan dengan data lengkap.
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-[30px] shadow-xl p-10 card-hover border">

            <div class="w-20 h-20 rounded-3xl bg-pink-100 flex items-center justify-center text-5xl">
                📝
            </div>

            <h2 class="text-3xl font-bold text-slate-800 mt-8">
                Izin & Cuti
            </h2>

            <p class="text-slate-500 text-xl mt-5 leading-relaxed">
                Pengajuan izin dan cuti pegawai dapat dilakukan secara online dan tercatat otomatis.
            </p>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-[30px] shadow-xl p-10 card-hover border">

            <div class="w-20 h-20 rounded-3xl bg-green-100 flex items-center justify-center text-5xl">
                📈
            </div>

            <h2 class="text-3xl font-bold text-slate-800 mt-8">
                Dashboard Statistik
            </h2>

            <p class="text-slate-500 text-xl mt-5 leading-relaxed">
                Pantau statistik kehadiran pegawai melalui dashboard interaktif dan modern.
            </p>

        </div>

    </div>

</section>

<!-- SECURITY -->
<section class="max-w-7xl mx-auto px-6 pb-24">

    <div class="bg-green-50 border border-green-200 rounded-[30px] p-10 flex items-center gap-8 shadow-lg">

        <div class="w-24 h-24 rounded-full bg-green-500 flex items-center justify-center text-white text-5xl shadow-xl">
            ✔
        </div>

        <div>

            <h2 class="text-4xl font-extrabold text-green-700">
                Aman & Terpercaya
            </h2>

            <p class="text-slate-600 text-2xl mt-4 leading-relaxed">
                Data absensi pegawai tersimpan aman di dalam sistem dan hanya dapat diakses oleh administrator.
            </p>

        </div>

    </div>

</section>

</body>
</html>