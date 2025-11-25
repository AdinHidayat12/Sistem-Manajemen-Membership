<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ADHI PROJECT - Aplikasi Input Data Anggota</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> <!-- Untuk ikon sosial -->
  <style>
    html, body { scroll-behavior: smooth; }
    .feature-slide {
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
    }
    .feature-item {
      scroll-snap-align: start;
      flex: 0 0 90%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .feature-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    @media (min-width: 768px) {
      .feature-item { flex: 0 0 30%; }
    }
    .hero-bg {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .profile-img {
      border-radius: 50%;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease;
    }
    .profile-img:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body class="bg-gradient-to-br from-cyan-50 via-blue-50 to-indigo-100 min-h-screen flex flex-col font-sans">
  <!-- Header -->
  <header class="flex items-center justify-between px-6 py-4 bg-white/80 backdrop-blur-lg shadow-lg sticky top-0 z-50 border-b border-gray-200">
    <div class="flex items-center gap-3">
      <img src="ADHI PROJECT.png" alt="Logo ADHI PROJECT" class="w-12 h-12 rounded-full shadow-md">
      <h1 class="font-bold text-xl text-gray-800">ADHI PROJECT</h1>
    </div>
    <nav class="flex gap-4">
      @if (Route::has('login'))
        @auth
          @php
            $route = '';
            switch (Auth::user()->role) {
              case 'user':
                $route = route('user.dashboard');
                break;
              default:
                $route = route('dashboard');
                break;
            }
          @endphp
          <a href="{{ $route }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2 rounded-full font-medium hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-md">
            Dashboard
          </a>
        @else
          <button id="btnLogin" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2 rounded-full font-medium hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-md">
            Masuk
          </button>
          <a href="/register" class="bg-white text-indigo-600 px-5 py-2 rounded-full font-medium border border-indigo-600 hover:bg-indigo-50 transition-all duration-300 shadow-md">
            Daftar Sekarang
          </a>
        @endauth
      @endif
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero-bg text-white px-6 md:px-16 py-16 flex flex-col md:flex-row items-center justify-between gap-8">
    <div class="flex-1 animate-fade-in">
      <h2 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6 drop-shadow-lg">
        APLIKASI INPUT DATA ANGGOTA
      </h2>
      <p class="text-lg md:text-xl text-gray-200 mb-8 leading-relaxed">
        Platform modern untuk mengelola data anggota dengan mudah dan efisien. Desain elegan, cepat, dan aman.
      </p>
      <div class="flex gap-4">
        <button id="openLogin" class="bg-white text-indigo-600 px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition-all duration-300 shadow-lg">
          Login
        </button>
        <button id="openRegister" class="border-2 border-white text-white px-8 py-3 rounded-full font-bold hover:bg-white hover:text-indigo-600 transition-all duration-300">
          Register
        </button>
      </div>
    </div>
    <div class="flex-1 flex justify-center">
      <img src="/images/Gambar1.png" alt="Ilustrasi Aplikasi Input Data Anggota" class="w-80 h-80 md:w-96 md:h-96 rounded-2xl shadow-2xl animate-bounce-in">
    </div>
  </section>

  <!-- Feature Slider -->
  <section class="px-6 md:px-16 py-16 bg-white/50 backdrop-blur-sm">
    <h3 class="text-3xl font-bold text-center mb-12 text-gray-800">Fitur Unggulan</h3>
    <div id="featureSlider" class="feature-slide flex overflow-x-auto gap-6 pb-6">
      <div class="feature-item bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
        <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full mx-auto mb-6 flex items-center justify-center">
          <i class="fas fa-user-plus text-white text-2xl"></i>
        </div>
        <h4 class="font-bold text-xl mb-3 text-gray-800">Input Data Anggota</h4>
        <p class="text-gray-600 leading-relaxed">Mudah menginput data anggota secara efisien dengan antarmuka intuitif.</p>
      </div>
      <div class="feature-item bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
        <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-teal-500 rounded-full mx-auto mb-6 flex items-center justify-center">
          <i class="fas fa-cogs text-white text-2xl"></i>
        </div>
        <h4 class="font-bold text-xl mb-3 text-gray-800">CRUD Lengkap</h4>
        <p class="text-gray-600 leading-relaxed">Kelola data (Create, Read, Update, Delete) dengan mudah dan aman.</p>
      </div>
      <div class="feature-item bg-white rounded-2xl p-8 shadow-lg text-center border border-gray-100">
        <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full mx-auto mb-6 flex items-center justify-center">
          <i class="fas fa-palette text-white text-2xl"></i>
        </div>
        <h4 class="font-bold text-xl mb-3 text-gray-800">UI/UX Modern</h4>
        <p class="text-gray-600 leading-relaxed">Desain responsif dan tampilan profesional untuk pengalaman terbaik.</p>
      </div>
    </div>
    <!-- Indikator Slider -->
    <div class="flex justify-center mt-6">
      <div class="flex gap-2">
        <div class="w-3 h-3 bg-indigo-600 rounded-full cursor-pointer" onclick="scrollToSlide(0)"></div>
        <div class="w-3 h-3 bg-gray-300 rounded-full cursor-pointer" onclick="scrollToSlide(1)"></div>
        <div class="w-3 h-3 bg-gray-300 rounded-full cursor-pointer" onclick="scrollToSlide(2)"></div>
      </div>
    </div>
  </section>

  <!-- Profile Section -->
  <section class="px-6 md:px-16 py-16 bg-gradient-to-r from-yellow-50 to-orange-50">
    <div class="flex flex-col md:flex-row items-center gap-12">
      <div class="flex-1">
        <h3 class="text-2xl font-bold text-red-500 mb-2">HAI!</h3>
        <h2 class="text-4xl md:text-5xl font-extrabold mb-4 text-gray-800">SAYA Adin Hidayat.</h2>
        <p class="text-gray-700 mb-4 leading-relaxed">
          Saya seorang web developer profesional yang berfokus pada pengembangan aplikasi berbasis web dengan teknologi Laravel, PHP, HTML, CSS, dan JavaScript.
        </p>
        <p class="text-gray-700 mb-8 leading-relaxed">
          Saya memiliki pengalaman dalam membangun sistem informasi manajemen, aplikasi CRUD, serta pengelolaan data berbasis database dengan desain antarmuka modern dan responsif menggunakan Tailwind CSS.
        </p>
        <button class="bg-gradient-to-r from-yellow-400 to-orange-500 text-black px-8 py-3 font-bold rounded-full hover:from-yellow-500 hover:to-orange-600 transition-all duration-300 shadow-lg">
          LET'S CHAT
        </button>
      </div>
      <div class="flex-1 flex justify-center">
        <img src="/images/Gambar2.png" alt="Foto Adin Hidayat" class="w-80 h-80 md:w-96 md:h-96 object-cover profile-img">
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-12 mt-auto">
    <div class="max-w-7xl mx-auto px-6 text-center md:text-left">
      <div class="flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
          <h4 class="font-bold text-lg mb-2">ADHI PROJECT</h4>
          <p class="text-gray-400">Platform modern untuk pengelolaan data anggota.</p>
        </div>
        <div>
          <p class="text-sm text-gray-400 mb-2">Kontak Kami:</p>
          <p class="text-sm">Phone: (123) 456-7890 | Email: hello@adhiproject.com</p>
        </div>
        <div>
          <p class="text-sm text-gray-400 mb-2">Ikuti Kami:</p>
          <div class="flex justify-center md:justify-start gap-4">
            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
              <i class="fab fa-instagram text-2xl"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
              <i class="fab fa-facebook text-2xl"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
              <i class="fab fa-twitter text-2xl"></i>
            </a>
          </div>
        </div>
      </div>
      <hr class="my-6 border-gray-700">
      <p class="text-center text-gray-400 text-sm">&copy; 2023 ADHI PROJECT. All rights reserved.</p>
    </div>
  </footer>

  <!-- Modal Login -->
  <div id="modalLogin" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl w-full max-w-md shadow-2xl animate-scale-in">
      <h3 class="text-2xl font-bold mb-6 text-center text-gray-800">Login</h3>
      <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <input type="email" name="email" placeholder="Email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
        <input type="password" name="password" placeholder="Password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
        <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-lg font-bold hover:from-indigo-700 hover:to-blue-700 transition-all duration-300">
          Masuk
        </button>
      </form>
      <button id="closeLogin" class="mt-6 text-sm text-gray-500 w-full text-center hover:text-gray-700 transition-colors duration-300">
        Tutup
      </button>
    </div>
  </div>

  <!-- Modal Register -->
  <div id="modalRegister" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl w-full max-w-md shadow-2xl animate-scale-in">
      <h3 class="text-2xl font-bold mb-6 text-center text-gray-800">Register</h3>
      <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
        <input type="email" name="email" placeholder="Email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
        <input type="password" name="password" placeholder="Password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
        <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-lg font-bold hover:from-indigo-700 hover:to-blue-700 transition-all duration-300">
          Daftar
        </button>
      </form>
      <button id="closeRegister" class="mt-6 text-sm text-gray-500 w-full text-center hover:text-gray-700 transition-colors duration-300">
        Tutup
      </button>
    </div>
  </div>

  <script>
    const featureSlider = document.getElementById('featureSlider');
    let scrollAmount = 0;
    let currentSlide = 0;
    const totalSlides = 3;

    function scrollToSlide(slideIndex) {
      scrollAmount = slideIndex * 300;
      featureSlider.scrollTo({ left: scrollAmount, behavior: 'smooth' });
      updateIndicators(slideIndex);
    }

    function updateIndicators(activeIndex) {
      const indicators = document.querySelectorAll('.flex.gap-2 > div');
      indicators.forEach((ind, idx) => {
        ind.classList.toggle('bg-indigo-600', idx === activeIndex);
        ind.classList.toggle('bg-gray-300', idx !== activeIndex);
      });
    }

    setInterval(() => {
      currentSlide = (currentSlide + 1) % totalSlides;
      scrollToSlide(currentSlide);
    }, 4000);

    const modalLogin = document.getElementById('modalLogin');
    const modalRegister = document.getElementById('modalRegister');

    function openModal(modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeModal(modal) {
      modal.classList.remove('flex');
      modal.classList.add('hidden');
    }

    document.getElementById('btnLogin').onclick = () => openModal(modalLogin);
    document.getElementById('openLogin').onclick = () => openModal(modalLogin);
    document.getElementById('openRegister').onclick = () => openModal(modalRegister);

    document.getElementById('closeLogin').onclick = () => closeModal(modalLogin);
    document.getElementById('closeRegister').onclick = () => closeModal(modalRegister);

    // Tutup modal saat klik di luar
    window.onclick = (event) => {
      if (event.target === modalLogin) closeModal(modalLogin);
      if (event.target === modalRegister) closeModal(modalRegister);
    };
  </script>
</body>
</html>
