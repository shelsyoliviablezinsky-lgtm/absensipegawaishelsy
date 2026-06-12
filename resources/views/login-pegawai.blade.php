<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pegawai</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body{
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-green-600 via-emerald-500 to-teal-600 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-10 rounded-3xl shadow-2xl">

        <div class="text-center mb-8">

            <div class="text-6xl mb-4">
                👨‍💼
            </div>

            <h1 class="text-3xl font-extrabold text-gray-800">
                Login Pegawai
            </h1>

            <p class="text-gray-500 mt-2">
                Sistem Absensi Pegawai
            </p>

        </div>

        <form action="/dashboard" method="GET">

            <div class="mb-4">

                <label class="block font-semibold mb-2">
                    NIP
                </label>

                <input
                    type="text"
                    placeholder="Masukkan NIP"
                    class="w-full border p-3 rounded-xl">

            </div>

            <div class="mb-6">

                <label class="block font-semibold mb-2">
                    Password
                </label>

                <input
                    type="password"
                    placeholder="Masukkan Password"
                    class="w-full border p-3 rounded-xl">

            </div>

            <button
                type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-bold">

                Login

            </button>

        </form>

        <div class="mt-6 bg-gray-100 rounded-xl p-4">

            <h3 class="font-bold mb-2">
                Akun Dummy
            </h3>

            <p>NIP : 12345</p>
            <p>Password : pegawai123</p>

        </div>

        <a href="/"
           class="block text-center mt-6 text-green-600 font-semibold">
            ← Kembali ke Beranda
        </a>

    </div>

</body>
</html>