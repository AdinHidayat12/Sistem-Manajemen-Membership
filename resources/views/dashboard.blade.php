<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - ADHI PROJECT</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> <!-- Untuk ikon -->
  <style>
    html, body { scroll-behavior: smooth; }
    .dashboard-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .dashboard-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body class="bg-gradient-to-br from-cyan-50 via-blue-50 to-indigo-100 min-h-screen flex flex-col font-sans">
  <!-- Header Dashboard -->
  <header class="flex items-center justify-between px-6 py-4 bg-white/80 backdrop-blur-lg shadow-lg sticky top-0 z-50 border-b border-gray-200">
    <div class="flex items-center gap-3">
      <img src="ADHI PROJECT.png" alt="Logo ADHI PROJECT" class="w-12 h-12 rounded-full shadow-md">
      <h1 class="font-bold text-xl text-gray-800">Dashboard - ADHI PROJECT</h1>
    </div>
    <nav class="flex gap-4 items-center">
      <span class="text-gray-700 font-medium">Selamat datang, {{ Auth::user()->name }}!</span>
      <!-- Tombol Logout -->
      <form method="POST" action="{{ route('logout') }}" class="inline">
        @csrf
        <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-5 py-2 rounded-full font-medium hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-md">
          <i class="fas fa-sign-out-alt mr-2"></i>Logout
        </button>
      </form>
    </nav>
  </header>

  <!-- Main Content -->
  <main class="flex-1 px-6 md:px-16 py-12">
    <div class="max-w-7xl mx-auto">
      <!-- Welcome Section -->
      <section class="bg-white rounded-2xl p-8 shadow-lg mb-12">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Selamat Datang di Dashboard</h2>
        <p class="text-gray-600 leading-relaxed">
          Kelola data anggota Anda dengan mudah. Akses fitur CRUD, laporan, dan pengaturan akun dari sini.
        </p>
      </section>

      <!-- Dashboard Cards -->
      <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="dashboard-card bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-pink-500 rounded-full mx-auto mb-6 flex items-center justify-center">
            <!-- Ikon Image Online untuk Profil -->
           <img src="{{ asset('images/icon/tambah.png') }}" alt="Ikon Profil" class="w-8 h-8 filter brightness-0 invert">
          </div>
          <h3 class="font-bold text-xl mb-3 text-gray-800">Tambah Anggota</h3>
          <p class="text-gray-600 mb-4">Input data anggota baru dengan cepat.</p>
          <a href="{{ route('tambah.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-full font-medium hover:from-blue-700 hover:to-indigo-700 transition-all duration-300">
            Tambah
          </a>
        </div>
        <div class="dashboard-card bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-pink-500 rounded-full mx-auto mb-6 flex items-center justify-center">
            <!-- Ikon Image Online untuk Profil -->
            <img src="{{ asset('images/icon/members.png') }}" alt="Ikon Profil" class="w-8 h-8 filter brightness-0 invert">
          </div>
          <h3 class="font-bold text-xl mb-3 text-gray-800">Daftar Anggota</h3>
          <p class="text-gray-600 mb-4">Lihat dan kelola semua data anggota.</p>
          <a href="" class="bg-gradient-to-r from-green-600 to-teal-600 text-white px-6 py-2 rounded-full font-medium hover:from-green-700 hover:to-teal-700 transition-all duration-300">
            Lihat
          </a>
        </div>
        <div class="dashboard-card bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-pink-500 rounded-full mx-auto mb-6 flex items-center justify-center">
            <!-- Ikon Image Online untuk Profil -->
          <img src="{{ asset('images/icon/report.png') }}" alt="Ikon Profil" class="w-8 h-8 filter brightness-0 invert">
          </div>
          <h3 class="font-bold text-xl mb-3 text-gray-800">Laporan</h3>
          <p class="text-gray-600 mb-4">Generate laporan data anggota.</p>
          <a href="" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-2 rounded-full font-medium hover:from-purple-700 hover:to-pink-700 transition-all duration-300">
            Lihat Laporan
          </a>
        </div>
        <div class="dashboard-card bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-pink-500 rounded-full mx-auto mb-6 flex items-center justify-center">
            <!-- Ikon Image Online untuk Profil -->
            <img src="{{ asset('images/icon/config.png') }}" alt="Ikon Profil" class="w-8 h-8 filter brightness-0 invert">
          </div>
          <h3 class="font-bold text-xl mb-3 text-gray-800">Edit Anggota</h3>
          <p class="text-gray-600 mb-4">Update informasi anggota yang ada.</p>
          <a href="" class="bg-gradient-to-r from-yellow-600 to-orange-600 text-white px-6 py-2 rounded-full font-medium hover:from-yellow-700 hover:to-orange-700 transition-all duration-300">
            Edit
          </a>
        </div>
        <div class="dashboard-card bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-pink-500 rounded-full mx-auto mb-6 flex items-center justify-center">
            <!-- Ikon Image Online untuk Profil -->
             <img src="{{ asset('images/icon/profile.png') }}" alt="Ikon Profil" class="w-8 h-8 filter brightness-0 invert">
          </div>
          <h3 class="font-bold text-xl mb-3 text-gray-800">Profil Saya</h3>
          <p class="text-gray-600 mb-4">Kelola informasi profil Anda.</p>
          <a href="" class="bg-gradient-to-r from-red-600 to-pink-600 text-white px-6 py-2 rounded-full font-medium hover:from-red-700 hover:to-pink-700 transition-all duration-300">
            Lihat Profil
          </a>
        </div>
        <div class="dashboard-card bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-pink-500 rounded-full mx-auto mb-6 flex items-center justify-center">
            <!-- Ikon Image Online untuk Profil -->
             <img src="{{ asset('images/icon/settings.png') }}" alt="Ikon Profil" class="w-8 h-8 filter brightness-0 invert">
          </div>
          <h3 class="font-bold text-xl mb-3 text-gray-800">Pengaturan</h3>
          <p class="text-gray-600 mb-4">Konfigurasi aplikasi dan akun.</p>
          <a href="" class="bg-gradient-to-r from-gray-600 to-gray-700 text-white px-6 py-2 rounded-full font-medium hover:from-gray-700 hover:to-gray-800 transition-all duration-300">
            Pengaturan
          </a>
        </div>
      </section>

      <!-- Quick Stats (Opsional) -->
      <section class="bg-white rounded-2xl p-8 shadow-lg mt-12">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Statistik Cepat</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="text-center">
            <div class="text-4xl font-bold text-blue-600 mb-2">{{ $totalMembers ?? 0 }}</div>
            <p class="text-gray-600">Total Anggota</p>
          </div>
          <div class="text-center">
            <div class="text-4xl font-bold text-green-600 mb-2">{{ $activeMembers ?? 0 }}</div>
            <p class="text-gray-600">Anggota Aktif</p>
          </div>
          <div class="text-center">
            <div class="text-4xl font-bold text-purple-600 mb-2">{{ $newMembers ?? 0 }}</div>
            <p class="text-gray-600">Anggota Baru Bulan Ini</p>
          </div>
        </div>
      </section>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-8 mt-auto">
    <div class="max-w-7xl mx-auto px-6 text-center">
      <p class="text-gray-400 text-sm">&copy; 2023 ADHI PROJECT. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Tambahkan interaktivitas jika diperlukan, misalnya konfirmasi logout
    document.querySelector('form[action*="logout"]').addEventListener('submit', function(e) {
      if (!confirm('Apakah Anda yakin ingin logout?')) {
        e.preventDefault();
      }
    });
  </script>
</body>
</html>
