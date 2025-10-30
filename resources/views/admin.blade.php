<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Manajemen Data TBS</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Font Inter dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Load Ikon Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Load Chart.js untuk Grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0fdf4;
            /* Light Green Background */
        }

        /* Custom Scrollbar Styling (Optional, for aesthetics) */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f0fdf4;
        }

        ::-webkit-scrollbar-thumb {
            background: #15803d;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #16a34a;
        }

        /* Sidebar Link Styling */
        .sidebar-link {
            transition: all 0.2s;
            position: relative;
        }

        .sidebar-link.active {
            background-color: #166534;
            /* Darker Green for Active */
            border-left: 4px solid #fde047;
            /* Yellow accent line */
            padding-left: 16px;
        }

        .sidebar-link:not(.active):hover {
            background-color: #22c55e;
            /* Brighter green on hover */
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden">

    <!-- Sidebar / Menu Samping (Warna Hijau Sawit) -->
    <aside id="sidebar"
        class="flex-shrink-0 w-64 bg-[#14532d] text-white fixed h-full z-20 md:static transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out shadow-xl">
        <div class="p-6 h-full flex flex-col justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-[#fde047] text-center border-b border-gray-600/50 pb-4 mb-6">
                    🌴 TBS Admin
                </h1>
                <nav class="space-y-2">
                    <!-- Menu 🏠 Dashboard (Active) -->
                    <a href="#"
                        class="sidebar-link active flex items-center p-3 rounded-xl transition duration-150">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- Menu 💰 Harga TBS -->
                    <a href="#" class="sidebar-link flex items-center p-3 rounded-xl transition duration-150">
                        <i data-lucide="dollar-sign" class="w-5 h-5 mr-3"></i>
                        <span>Harga TBS</span>
                    </a>

                    <!-- Menu 📊 Data Timbangan -->
                    <a href="#" class="sidebar-link flex items-center p-3 rounded-xl transition duration-150">
                        <i data-lucide="scale" class="w-5 h-5 mr-3"></i>
                        <span>Data Timbangan</span>
                    </a>

                    <!-- Menu 👥 Data Pengguna -->
                    <a href="#" class="sidebar-link flex items-center p-3 rounded-xl transition duration-150">
                        <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                        <span>Data Pengguna</span>
                    </a>

                    <!-- Menu 📁 Laporan -->
                    <a href="#" class="sidebar-link flex items-center p-3 rounded-xl transition duration-150">
                        <i data-lucide="file-text" class="w-5 h-5 mr-3"></i>
                        <span>Laporan</span>
                    </a>

                    <!-- Menu ⚙️ Pengaturan -->
                    <a href="#" class="sidebar-link flex items-center p-3 rounded-xl transition duration-150">
                        <i data-lucide="settings" class="w-5 h-5 mr-3"></i>
                        <span>Pengaturan</span>
                    </a>
                </nav>
            </div>

            <!-- Menu 🔒 Logout -->
            <div class="pt-4 border-t border-gray-600/50">
                <a href="/logout"
                    class="sidebar-link flex items-center p-3 rounded-xl text-red-300 hover:bg-red-700 transition duration-150">
                    <i data-lucide="log-out" class="w-5 h-5 mr-3"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Header/Navbar -->
        <header class="flex items-center justify-between p-5 bg-white border-b border-gray-200 shadow-md">
            <!-- Tombol Toggle Sidebar (Hanya di Mobile) -->
            <button id="sidebar-toggle" class="md:hidden text-gray-600 hover:text-[#166534] focus:outline-none">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
            <h2 class="text-2xl font-bold text-gray-800">Management Data TBS pada RAM Kelapa Sawit</h2>
            <!-- Contoh header kanan -->
            <div class="flex items-center space-x-3">
                <span class="font-semibold text-gray-700">
                    Halo, {{ session('username') }}👋
                </span>
                <div
                    class="w-8 h-8 bg-green-800 text-white flex items-center justify-center rounded-full font-bold uppercase">
                    {{ substr(session('username'), 0, 2) }}
                </div>
            </div>

        </header>

        <!-- Main Content Body -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8">
            <!-- Banner Sambutan dan Deskripsi Singkat -->
            <div
                class="bg-gradient-to-r from-[#86efac] to-[#34d399] p-6 sm:p-8 rounded-xl shadow-lg mb-8 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10"
                    style="background-image: url('https://placehold.co/800x200/ffffff/000?text=Palm+Pattern'); background-size: cover;">
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-[#065f46] relative z-10">
                    Selamat Datang di Website Manajemen Data TBS
                </h1>
                <p class="mt-2 text-[#065f46] text-lg relative z-10 font-medium">
                    Platform terpusat untuk mengelola seluruh data Tandan Buah Segar, mulai dari harga harian, data
                    timbangan, hingga administrasi pengguna.
                </p>
                <p class="mt-1 text-[#065f46] text-sm relative z-10">
                    Gunakan menu di samping untuk navigasi.
                </p>
            </div>

            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Ringkasan Kinerja (Hari Ini)</h2>

            <!-- Grid Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                <!-- Kartu 1: Total TBS -->
                <div
                    class="bg-white p-6 rounded-xl shadow-xl border-b-4 border-lime-500 hover:shadow-2xl transition duration-300">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Total TBS (Kg)</p>
                        <i data-lucide="box" class="w-6 h-6 text-lime-600"></i>
                    </div>
                    <p class="text-4xl font-extrabold text-gray-900 mt-2">{{ $totalTBS ?? '12.500' }}</p>
                    <p class="text-sm text-lime-600 mt-1 font-medium">↑ Data Timbangan Hari Ini</p>
                </div>

                <!-- Kartu 2: Total Petani -->
                <div
                    class="bg-white p-6 rounded-xl shadow-xl border-b-4 border-green-700 hover:shadow-2xl transition duration-300">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Total Petani</p>
                        <i data-lucide="user-check" class="w-6 h-6 text-green-700"></i>
                    </div>
                    <p class="text-4xl font-extrabold text-gray-900 mt-2">{{ $totalPetani ?? '155' }}</p>
                    <p class="text-sm text-green-700 mt-1 font-medium">👥 Terdaftar di Sistem</p>
                </div>

                <!-- Kartu 3: Harga Hari Ini -->
                <div
                    class="bg-white p-6 rounded-xl shadow-xl border-b-4 border-yellow-500 hover:shadow-2xl transition duration-300">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Harga TBS / Kg</p>
                        <i data-lucide="trending-up" class="w-6 h-6 text-yellow-600"></i>
                    </div>
                    <!-- Menggunakan PHP untuk format number jika variabel ada, atau hardcode jika tidak -->
                    <p class="text-4xl font-extrabold text-gray-900 mt-2">Rp
                        {{ number_format($hargaHariIni ?? 2150, 0, ',', '.') }}</p>
                    <p class="text-sm text-red-500 mt-1 font-medium">↓ Fluktuasi Harian</p>
                </div>
            </div>

            <!-- Bagian Visualisasi Utama (Grafik) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
                <!-- Kolom Kiri: Grafik Area -->
                <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-xl">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="bar-chart-2" class="w-5 h-5 mr-2 text-lime-600"></i>
                        Grafik Penimbangan Mingguan
                    </h3>
                    <!-- Area Canvas untuk Chart.js -->
                    <div class="w-full h-80">
                        <canvas id="timbanganChart"></canvas>
                    </div>
                </div>

                <!-- Kolom Kanan: Aksi Cepat -->
                <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-xl flex flex-col">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i data-lucide="zap" class="w-5 h-5 mr-2 text-orange-500"></i>
                        Aksi Cepat
                    </h3>
                    <div class="space-y-3 flex-1">
                        <a href="#"
                            class="block bg-green-500 text-white p-3 rounded-lg text-center font-semibold hover:bg-green-600 transition shadow-md">
                            Input Harga TBS Baru
                        </a>
                        <a href="#"
                            class="block bg-yellow-500 text-gray-800 p-3 rounded-lg text-center font-semibold hover:bg-yellow-600 transition shadow-md">
                            Konfirmasi Timbangan
                        </a>
                        <a href="#"
                            class="block bg-blue-500 text-white p-3 rounded-lg text-center font-semibold hover:bg-blue-600 transition shadow-md">
                            Unduh Laporan Hari Ini
                        </a>
                    </div>
                </div>
            </div>

            <!-- Deskripsi Singkat Semua Menu -->
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 border-t pt-8">Eksplorasi Menu Utama</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Menu Harga TBS -->
                <div class="bg-white p-6 rounded-xl shadow-xl border-l-4 border-yellow-500">
                    <div class="flex items-center mb-3">
                        <i data-lucide="dollar-sign" class="w-6 h-6 mr-3 text-yellow-600"></i>
                        <h3 class="text-lg font-bold text-gray-800">Harga TBS</h3>
                    </div>
                    <p class="text-sm text-gray-600">Kelola dan perbarui harga pembelian Tandan Buah Segar (TBS) secara
                        harian. Penting untuk memastikan transparansi harga kepada petani.</p>
                </div>

                <!-- Menu Data Timbangan -->
                <div class="bg-white p-6 rounded-xl shadow-xl border-l-4 border-lime-500">
                    <div class="flex items-center mb-3">
                        <i data-lucide="scale" class="w-6 h-6 mr-3 text-lime-600"></i>
                        <h3 class="text-lg font-bold text-gray-800">Data Timbangan</h3>
                    </div>
                    <p class="text-sm text-gray-600">Lihat, edit, hapus, dan konfirmasi semua data hasil penimbangan
                        yang diinput oleh Tukang Timbang. Pusat kontrol data transaksi TBS.</p>
                </div>

                <!-- Menu Data Pengguna -->
                <div class="bg-white p-6 rounded-xl shadow-xl border-l-4 border-green-700">
                    <div class="flex items-center mb-3">
                        <i data-lucide="users" class="w-6 h-6 mr-3 text-green-700"></i>
                        <h3 class="text-lg font-bold text-gray-800">Data Pengguna</h3>
                    </div>
                    <p class="text-sm text-gray-600">Manajemen akun untuk staf Anda (Tukang Timbang dan Bendahara).
                        Tambah, hapus, atau ubah peran akses pengguna sistem.</p>
                </div>

                <!-- Menu Laporan -->
                <div class="bg-white p-6 rounded-xl shadow-xl border-l-4 border-blue-500">
                    <div class="flex items-center mb-3">
                        <i data-lucide="file-text" class="w-6 h-6 mr-3 text-blue-600"></i>
                        <h3 class="text-lg font-bold text-gray-800">Laporan</h3>
                    </div>
                    <p class="text-sm text-gray-600">Buat rekapitulasi data penimbangan dan keuangan per hari atau per
                        bulan. Fasilitas ekspor ke format Excel atau PDF tersedia.</p>
                </div>

                <!-- Menu Pengaturan -->
                <div class="bg-white p-6 rounded-xl shadow-xl border-l-4 border-gray-500">
                    <div class="flex items-center mb-3">
                        <i data-lucide="settings" class="w-6 h-6 mr-3 text-gray-600"></i>
                        <h3 class="text-lg font-bold text-gray-800">Pengaturan</h3>
                    </div>
                    <p class="text-sm text-gray-600">Kelola informasi profil akun Admin, termasuk penggantian kata
                        sandi dan pengaturan sistem lainnya.</p>
                </div>

            </div>


        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 p-4 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} Aplikasi TBS - Dikelola oleh Admin.
        </footer>
    </div>

    <script>
        // Inisialisasi ikon Lucide
        lucide.createIcons();

        // Data dummy untuk grafik
        const dummyLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        const dummyData = [3500, 4200, 2800, 5100, 4500, 5800, 4000]; // Dalam Kg

        // Fungsi untuk merender grafik menggunakan Chart.js
        function renderChart() {
            const ctx = document.getElementById('timbanganChart');

            new Chart(ctx, {
                type: 'bar', // Menggunakan bar chart untuk visualisasi data harian
                data: {
                    labels: dummyLabels,
                    datasets: [{
                        label: 'Total TBS (Kg)',
                        data: dummyData,
                        backgroundColor: [
                            '#4ade80', // green-400
                            '#22c55e', // green-500
                            '#16a34a', // green-600
                            '#15803d', // green-700
                            '#4ade80',
                            '#22c55e',
                            '#16a34a'
                        ],
                        borderColor: '#14532d',
                        borderWidth: 1,
                        borderRadius: 5,
                        hoverBackgroundColor: '#fde047'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // Penting agar grafik mengisi div
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Berat TBS (Kg)'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: false,
                            text: 'Grafik Penimbangan Mingguan'
                        }
                    }
                }
            });
        }

        // Logika untuk toggle sidebar di tampilan mobile
        const sidebar = document.getElementById('sidebar');
        const toggleButton = document.getElementById('sidebar-toggle');
        const mainContent = document.querySelector('.main-content');

        // Render chart setelah semua elemen DOM dimuat
        window.addEventListener('load', renderChart);

        toggleButton.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });

        // Menutup sidebar saat klik di luar (hanya untuk mobile)
        document.addEventListener('click', (event) => {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggle = toggleButton.contains(event.target);

            if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth < 768 && !sidebar.classList.contains(
                    '-translate-x-full')) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>

</html>
