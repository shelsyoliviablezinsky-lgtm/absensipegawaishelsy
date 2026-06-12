@extends('layouts.app')

@section('content')

<div class="flex min-h-screen bg-slate-100">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-gradient-to-b from-green-700 to-emerald-900 text-white min-h-screen">

        <div class="p-6">

            <h1 class="text-3xl font-extrabold">
                ABSENSIKU
            </h1>

            <p class="text-green-200 mt-1">
                Dashboard Pegawai
            </p>

            <hr class="my-6 border-white/20">

            <nav class="space-y-2">

                <a href="{{ route('dashboardpegawai') }}"
                    class="block bg-white/20 p-4 rounded-xl">
                    🏠 Dashboard
                </a>

                <a href="{{ route('absen.masuk') }}"
                    class="block hover:bg-white/10 p-4 rounded-xl">
                    🕒 Absen Masuk
                </a>

                <a href="{{ route('absen.pulang') }}"
                    class="block hover:bg-white/10 p-4 rounded-xl">
                    🚪 Absen Pulang
                </a>

                <a href="{{ route('riwayat.absensi') }}"
                    class="block hover:bg-white/10 p-4 rounded-xl">
                    📅 Riwayat Absensi
                </a>

                <a href="{{ route('izin') }}"
                    class="block hover:bg-white/10 p-4 rounded-xl">
                    📝 Izin
                </a>

                <a href="{{ route('cuti') }}"
                    class="block hover:bg-white/10 p-4 rounded-xl">
                    🏖 Cuti
                </a>

                <a href="{{ route('profil') }}"
                    class="block hover:bg-white/10 p-4 rounded-xl">
                    👤 Profil Saya
                </a>

                <a href="{{ route('logout') }}"
                    class="block bg-red-500 p-4 rounded-xl text-center mt-8">
                    Logout
                </a>

            </nav>

        </div>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-8">

        <!-- HEADER -->
        <div class="bg-white rounded-3xl shadow p-8 mb-6">

            <div class="flex justify-between items-center">

                <div>

                    <h1 class="text-4xl font-bold text-slate-800">
                        Dashboard Pegawai
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Selamat Datang,
                        {{ Auth::user()->name ?? 'Pegawai' }}
                    </p>

                </div>

                <div class="bg-green-600 text-white px-5 py-3 rounded-xl">
                    Online
                </div>

            </div>

        </div>

        <!-- RUNNING TEXT -->
        <div class="bg-gradient-to-r from-green-600 to-emerald-700 text-white rounded-2xl p-4 mb-6">

            <marquee scrollamount="8">
                🎉 Selamat Datang di Sistem Presensi Pegawai |
                🕒 Jangan Lupa Melakukan Absensi Hari Ini |
                📅 Periksa Riwayat Kehadiran Anda |
                🚀 Semangat Bekerja dan Tetap Produktif
            </marquee>

        </div>

        <!-- KARTU STATISTIK -->
        <div class="grid md:grid-cols-4 gap-6 mb-6">

            <div class="bg-white p-6 rounded-3xl shadow">
                <p class="text-gray-500">Hadir</p>
                <h2 class="text-4xl font-bold text-green-600">
                    {{ $hadir ?? 0 }}
                </h2>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow">
                <p class="text-gray-500">Izin</p>
                <h2 class="text-4xl font-bold text-yellow-500">
                    {{ $izin ?? 0 }}
                </h2>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow">
                <p class="text-gray-500">Cuti</p>
                <h2 class="text-4xl font-bold text-blue-600">
                    {{ $cuti ?? 0 }}
                </h2>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow">
                <p class="text-gray-500">Terlambat</p>
                <h2 class="text-4xl font-bold text-red-500">
                    {{ $terlambat ?? 0 }}
                </h2>
            </div>

        </div>

        <!-- ABSENSI -->
        <div class="bg-white rounded-3xl shadow p-8 mb-6">

            <h2 class="text-2xl font-bold mb-5">
                Absensi Hari Ini
            </h2>

            <div class="flex gap-4">

                <form action="{{ route('absen.masuk.store') }}" method="POST">
                    @csrf
                    <button
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-2xl">
                        ✅ Absen Masuk
                    </button>
                </form>

                <form action="{{ route('absen.pulang.store') }}" method="POST">
                    @csrf
                    <button
                        class="bg-red-600 hover:bg-red-700 text-white px-8 py-4 rounded-2xl">
                        🚪 Absen Pulang
                    </button>
                </form>

            </div>

        </div>

        <!-- RIWAYAT -->
        <div class="bg-white rounded-3xl shadow p-8">

            <h2 class="text-2xl font-bold mb-5">
                Riwayat Absensi
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead>

                        <tr class="border-b">
                            <th class="text-left py-4">Tanggal</th>
                            <th class="text-left py-4">Masuk</th>
                            <th class="text-left py-4">Pulang</th>
                            <th class="text-left py-4">Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($absensi ?? [] as $item)

                        <tr class="border-b">

                            <td class="py-4">
                                {{ $item->tanggal }}
                            </td>

                            <td>
                                {{ $item->jam_masuk }}
                            </td>

                            <td>
                                {{ $item->jam_pulang }}
                            </td>

                            <td>
                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">
                                    {{ $item->status }}
                                </span>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="4" class="text-center py-5 text-gray-500">
                                Belum ada data absensi
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

@endsection