<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Aplikasi Manajemen TBS</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Font Inter dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Load Ikon Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0fdf4;
            /* Light Green Background matching Dashboard */
            background-image: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            /* Subtle gradient */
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
            <div class="w-full max-w-sm bg-white p-8 rounded-xl shadow-2xl border border-gray-100">

                <!-- Header Card -->
                <div class="text-center mb-6">
                    <h1 class="text-4xl font-extrabold text-[#14532d] mb-2">
                        🌴 <span class="text-[#fde047]">TBS</span> Login
                    </h1>
                    <p class="text-gray-500 font-medium">Selamat Datang, silahkan masukkan akun</p>
                </div>

                <!-- Flash Message -->
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm">
                        <strong class="font-bold">Error!</strong>
                        <ul class="mt-1 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm text-center">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div
                        class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-sm text-center">
                        {{ session('success') }}
                    </div>
                @endif



                <!-- Form Login -->
                <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Input Username -->
                    <div>
                        <label for="username" class="block text-sm font-semibold text-gray-700 mb-1 flex items-center">
                            <i data-lucide="user" class="w-4 h-4 mr-2 text-[#14532d]"></i> Username
                        </label>
                        <input type="text" name="username"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-[#16a34a] focus:border-[#16a34a] transition duration-150 shadow-inner"
                            id="username" placeholder="Masukkan username" required>
                    </div>

                    <!-- Input Password dengan Toggle Mata -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1 flex items-center">
                            <i data-lucide="lock" class="w-4 h-4 mr-2 text-[#14532d]"></i> Password
                        </label>
                        <div class="relative">
                            <input type="password" name="password"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-[#16a34a] focus:border-[#16a34a] transition duration-150 shadow-inner pr-10"
                                id="password" placeholder="Masukkan password" required>

                            <!-- Tombol Toggle Password Visibility. Default ikon adalah mata tercoret (eye-off). -->
                            <button type="button" id="togglePassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-[#14532d] focus:outline-none">
                                <i data-lucide="eye-off" class="w-5 h-5" id="passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Login -->
                    <div>
                        <button type="submit"
                            class="w-full bg-[#16a34a] text-white p-3 rounded-lg font-bold text-lg hover:bg-[#15803d] transition duration-200 shadow-lg shadow-green-500/50 transform hover:scale-[1.02] active:scale-[1.00]">
                            LOGIN
                        </button>
                    </div>
                </form>

                <!-- Link ke Register -->
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-600">
                        Belum punya akun?
                        <a href="{{ route('register.form') }}" class="text-[#16a34a] font-semibold hover:underline">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>


                <!-- Footer Card -->
                <div class="mt-6 text-center border-t pt-4">
                    <p class="text-xs text-gray-500 font-medium">
                        Anda masuk sebagai Administrator.
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        Hak Cipta &copy; {{ date('Y') }} Aplikasi TBS
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Inisialisasi ikon Lucide
        lucide.createIcons();

        // Logika untuk toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');

        togglePassword.addEventListener('click', function(e) {
            // Toggle atribut 'type'
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle ikon: jika tipe menjadi 'text' (nampak), gunakan 'eye' (mata terbuka).
            if (type === 'text') {
                passwordIcon.setAttribute('data-lucide', 'eye');
            } else {
                // Jika tipe menjadi 'password' (tersembunyi), gunakan 'eye-off' (mata tertutup/garis miring).
                passwordIcon.setAttribute('data-lucide', 'eye-off');
            }

            // Render ulang ikon agar perubahan terlihat
            lucide.createIcons();
        });
    </script>

</body>

</html>
