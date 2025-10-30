<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | Aplikasi TBS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0fdf4;
            background-image: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>
    <div class="container mx-auto p-4">
        <div class="flex justify-center items-center min-h-screen">
            <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-2xl border border-gray-100">

                <!-- Header -->
                <div class="text-center mb-6">
                    <h1 class="text-3xl font-extrabold text-[#14532d] mb-2">
                        🌿 Registrasi Akun
                    </h1>
                    <p class="text-gray-500 font-medium">Silakan isi data diri Anda</p>
                </div>

                <!-- Alert Error / Success -->
                @if ($errors->any() || session('error') || session('success'))
                    <div class="mb-4">
                        @if ($errors->any())
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm">
                                <strong class="font-bold">Error:</strong>
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm text-center">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-sm text-center">
                                {{ session('success') }}
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Form Registrasi -->
                <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-[#16a34a] focus:border-[#16a34a]" placeholder="Masukkan nama lengkap">
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                        <textarea name="alamat" rows="3" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-[#16a34a] focus:border-[#16a34a]" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-[#16a34a] focus:border-[#16a34a]">
                    </div>

                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-[#16a34a] focus:border-[#16a34a]" placeholder="Buat username">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-[#16a34a] focus:border-[#16a34a]" placeholder="Buat password">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" name="confirm_password" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-[#16a34a] focus:border-[#16a34a]" placeholder="Ulangi password">
                    </div>

                    <!-- Tombol -->
                    <div class="pt-2">
                        <button type="submit" class="w-full bg-[#16a34a] text-white p-3 rounded-lg font-bold hover:bg-[#15803d] transition">
                            DAFTAR
                        </button>
                    </div>

                    <div class="text-center text-sm mt-3">
                        Sudah punya akun?
                        <a href="{{ route('login.form') }}" class="text-[#16a34a] font-semibold hover:underline">Login</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>
</html>
