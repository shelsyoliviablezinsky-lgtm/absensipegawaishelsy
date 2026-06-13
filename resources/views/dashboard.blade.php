```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-gray-100">

<!-- Navbar -->
<nav class="bg-blue-700 text-white shadow-lg">
    <div class="flex justify-between items-center px-8 py-4">

        <h1 class="text-2xl font-bold">
            Sistem Absensi Pegawai
        </h1>

        <div class="flex items-center gap-3">
            <i class="fas fa-user-circle text-3xl"></i>

            <div>
                <p class="font-semibold">
                    {{ auth()->user()->nama }}
                </p>

                <small class="text-blue-200">
                    Pegawai
                </small>
            </div>
        </div>

    </div>
</nav>

<div class="flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen">

        <div class="p-6">

            <h2 class="text-xl font-bold mb-6">
                MENU PEGAWAI
            </h2>

            <ul class="space-y-2">

                <li>
                    <a href="{{ route('dashboard') }}"
                       class="block bg-blue-600 hover:bg-blue-700 p-3 rounded">
                        <i class="fas fa-home mr-2"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ url('/absensi') }}"
                       class="block hover:bg-blue-600 p-3 rounded">
                        <i class="fas fa-calendar-check mr-2"></i>
                        Absensi Saya
                    </a>
                </li>

                <li>
                    <a href="{{ url('/izin') }}"
                       class="block hover:bg-blue-600 p-3 rounded">
                        <i class="fas fa-file-alt mr-2"></i>
                        Pengajuan Izin
                    </a>
                </li>

                <li>
                    <a href="{{ url('/profil') }}"
                       class="block hover:bg-blue-600 p-3 rounded">
                        <i class="fas fa-user mr-2"></i>
                        Profil Saya
                    </a>
                </li>

                <li class="pt-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 p-3 rounded font-semibold">

                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout

                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </aside>

    <!-- Content -->
    <main class="flex-1 p-8">

        <h1 class="text-3xl font-bold mb-6">
            Dashboard Pegawai
        </h1>

        <!-- Statistik -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">

            <div class="bg-green-600 text-white p-6 rounded-xl shadow">
                <h3 class="text-lg">
                    Hadir Hari Ini
                </h3>

                <p class="text-4xl font-bold mt-2">
                    {{ $hadir ?? 0 }}
                </p>
            </div>

            <div class="bg-blue-600 text-white p-6 rounded-xl shadow">
                <h3 class="text-lg">
                    Total Kehadiran
                </h3>

                <p class="text-4xl font-bold mt-2">
                    {{ $total_hadir ?? 0 }}
                </p>
            </div>

            <div class="bg-yellow-500 text-white p-6 rounded-xl shadow">
                <h3 class="text-lg">
                    Total Izin
                </h3>

                <p class="text-4xl font-bold mt-2">
                    {{ $total_izin ?? 0 }}
                </p>
            </div>

        </div>

        <!-- Profil Pegawai -->
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-2xl font-bold mb-4">
                Informasi Pegawai
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full border">

                    <tbody>

                        <tr>
                            <td class="border p-3 font-semibold w-52">
                                Nama
                            </td>

                            <td class="border p-3">
                                {{ auth()->user()->nama }}
                            </td>
                        </tr>

                        <tr>
                            <td class="border p-3 font-semibold">
                                Username
                            </td>

                            <td class="border p-3">
                                {{ auth()->user()->username }}
                            </td>
                        </tr>

                        <tr>
                            <td class="border p-3 font-semibold">
                                Role
                            </td>

                            <td class="border p-3">
                                Pegawai
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>
```
