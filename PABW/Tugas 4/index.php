<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gamehunt Station — Destinasi Rental Konsol &amp; Rice N Noodle Majalengka</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
    body {
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background-color: #faf9f6;
      color: #0f172a;
    }
    .glass-nav {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
    }
    .hero-overlay {
      background: linear-gradient(105deg, rgba(15, 23, 42, 0.88) 0%, rgba(15, 23, 42, 0.62) 52%, rgba(15, 23, 42, 0.25) 100%);
    }
    .video-frame iframe {
      width: 100%;
      height: 100%;
      border: 0;
    }
    .card-hover {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-hover:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 28px -8px rgba(15, 23, 42, 0.14);
    }
    .modal-backdrop {
      background: rgba(15, 23, 42, 0.55);
      backdrop-filter: blur(4px);
    }
    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
    @keyframes slideInRight {
      from { transform: translateX(100%); }
      to { transform: translateX(0); }
    }
    .drawer-enter {
      animation: slideInRight 0.24s ease-out forwards;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .toast-enter {
      animation: fadeUp 0.22s ease-out forwards;
    }
  </style>
</head>
<body class="antialiased overflow-x-hidden">

  <!-- STICKY NAVIGATION -->
  <header class="sticky top-0 z-40 glass-nav border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
      <!-- Brand -->
      <button type="button" onclick="switchView('wisata')" class="flex items-center gap-2.5 text-left shrink-0 focus:outline-none">
        <div class="w-9 h-9 rounded-xl bg-blue-700 text-white flex items-center justify-center shadow-sm">
          <i data-lucide="gamepad-2" class="w-5 h-5"></i>
        </div>
        <div class="leading-tight">
          <div class="font-extrabold text-sm sm:text-base tracking-tight text-slate-900">GAMEHUNT <span class="text-blue-700">STATION</span></div>
          <div class="text-[11px] font-medium text-slate-500">Majalengka Kulon</div>
        </div>
      </button>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center gap-1 lg:gap-2 text-sm font-medium text-slate-600">
        <button type="button" onclick="navigateSection('beranda')" class="px-3 py-2 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">Beranda</button>
        <button type="button" onclick="navigateSection('video-tur')" class="px-3 py-2 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">Video Tur</button>
        <button type="button" onclick="navigateSection('rental')" class="px-3 py-2 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">Zona Konsol</button>
        <button type="button" onclick="navigateSection('kuliner')" class="px-3 py-2 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">Rice N Noodle</button>
        <button type="button" onclick="navigateSection('testimoni')" class="px-3 py-2 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition">Testimoni</button>
        <button type="button" id="nav-admin-btn" onclick="switchView('admin')" class="hidden px-3 py-2 rounded-lg hover:bg-slate-100 hover:text-slate-900 transition flex items-center gap-1.5">
          <i data-lucide="database" class="w-4 h-4"></i>
          <span>Database</span>
        </button>
      </nav>

      <!-- Right Actions -->
      <div class="flex items-center gap-2 shrink-0">
        <div id="user-role-pill" class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
          <i data-lucide="user" class="w-3.5 h-3.5"></i>
          <span id="user-role-label">Guest</span>
        </div>
        <button type="button" id="auth-btn" onclick="handleAuthButton()" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
          <i data-lucide="log-in" class="w-4 h-4"></i>
          <span id="auth-btn-label">Login Admin</span>
        </button>
        <button type="button" onclick="openCart()" class="relative inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-3.5 py-2 rounded-xl shadow-sm transition">
          <i data-lucide="shopping-bag" class="w-4 h-4"></i>
          <span class="hidden sm:inline">Pesanan</span>
          <span id="cart-badge" class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs font-bold bg-amber-400 text-slate-900 rounded-full">0</span>
        </button>
        <button type="button" onclick="toggleMobileMenu()" aria-label="Menu" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Nav Drawer -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 text-sm font-medium">
      <button type="button" onclick="navigateSection('beranda'); toggleMobileMenu();" class="w-full text-left px-3 py-2.5 rounded-lg hover:bg-slate-100">Beranda</button>
      <button type="button" onclick="navigateSection('video-tur'); toggleMobileMenu();" class="w-full text-left px-3 py-2.5 rounded-lg hover:bg-slate-100">Video Tur</button>
      <button type="button" onclick="navigateSection('rental'); toggleMobileMenu();" class="w-full text-left px-3 py-2.5 rounded-lg hover:bg-slate-100">Zona Rental Konsol</button>
      <button type="button" onclick="navigateSection('kuliner'); toggleMobileMenu();" class="w-full text-left px-3 py-2.5 rounded-lg hover:bg-slate-100">Kuliner Rice N Noodle</button>
      <button type="button" onclick="navigateSection('testimoni'); toggleMobileMenu();" class="w-full text-left px-3 py-2.5 rounded-lg hover:bg-slate-100">Testimoni Pengunjung</button>
      <button type="button" id="mobile-admin-btn" onclick="switchView('admin'); toggleMobileMenu();" class="hidden w-full text-left px-3 py-2.5 rounded-lg text-blue-700 bg-blue-50 flex items-center gap-2">
        <i data-lucide="database" class="w-4 h-4"></i>
        <span>Kelola Database &amp; Export SQL</span>
      </button>
      <button type="button" id="mobile-auth-btn" onclick="handleAuthButton(); toggleMobileMenu();" class="w-full text-left px-3 py-2.5 rounded-lg text-slate-800 bg-slate-100 flex items-center gap-2">
        <i data-lucide="log-in" class="w-4 h-4"></i>
        <span id="mobile-auth-label">Login Admin</span>
      </button>
    </div>
  </header>

  <!-- MAIN VIEW 1: TOURISM / CUSTOMER WEBSITE -->
  <main id="view-wisata">

    <!-- HERO BANNER -->
    <section id="beranda" class="relative w-full min-h-[460px] sm:min-h-[540px] flex items-center overflow-hidden bg-slate-900">
      <div class="absolute inset-0" style="background: radial-gradient(circle at 80% 20%, rgba(29,78,216,0.45) 0%, transparent 48%), radial-gradient(circle at 18% 82%, rgba(217,119,6,0.28) 0%, transparent 45%), linear-gradient(135deg, #0f172a 0%, #172554 55%, #0f172a 100%);"></div>
      <div class="absolute inset-0 opacity-15" style="background-image: linear-gradient(rgba(255,255,255,0.2) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 36px 36px;"></div>
      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 w-full">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-amber-300 text-xs font-semibold tracking-wide uppercase mb-5">
            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
            <span>Destinasi Gaming &amp; Kuliner · Majalengka Kulon</span>
          </div>
          <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-[1.12] mb-4">
            Main Konsol Next-Gen &amp; Nikmati Rice N Noodle dalam Satu Tempat
          </h1>
          <p class="text-base sm:text-lg text-slate-200 leading-relaxed mb-8">
            Selamat datang di <strong class="text-white">Gamehunt Station</strong> — ruang santai ber-AC di sebrang SMPN 4 Majalengka dengan layar QLED &amp; Mini LED 4K, kamar privat VVIP hingga Ultimate, serta sajian rice bowl, ramen, dan camilan favorit.
          </p>
          <div class="flex flex-wrap items-center gap-3">
            <button type="button" onclick="navigateSection('rental')" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-sm sm:text-base px-6 py-3 rounded-xl shadow-lg transition">
              <i data-lucide="calendar-check" class="w-4 h-4"></i>
              <span>Booking Zona Konsol</span>
            </button>
            <button type="button" onclick="navigateSection('kuliner')" class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 border border-white/30 text-white font-semibold text-sm sm:text-base px-6 py-3 rounded-xl transition">
              <i data-lucide="utensils" class="w-4 h-4"></i>
              <span>Pesan Makanan</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- TOURISM INFO STRIP -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex items-start gap-3.5">
          <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
            <i data-lucide="map-pinned" class="w-5 h-5"></i>
          </div>
          <div>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Lokasi Strategis</div>
            <div class="text-sm font-bold text-slate-900 mt-0.5">Jl. Kh. Abdul Halim</div>
            <div class="text-xs text-slate-500">Sebrang SMPN 4 Majalengka</div>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex items-start gap-3.5">
          <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="clock" class="w-5 h-5"></i>
          </div>
          <div>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Jam Operasional</div>
            <div class="text-sm font-bold text-slate-900 mt-0.5">Open Everyday</div>
            <div class="text-xs text-slate-500">Reservasi &amp; On The Spot</div>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex items-start gap-3.5">
          <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
            <i data-lucide="tv" class="w-5 h-5"></i>
          </div>
          <div>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Zona Bermain</div>
            <div class="text-sm font-bold text-slate-900 mt-0.5">5 Tier Konsol &amp; Room</div>
            <div class="text-xs text-slate-500">PS3, PS4 Pro, PS5 &amp; Nintendo</div>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex items-start gap-3.5">
          <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
            <i data-lucide="flame" class="w-5 h-5"></i>
          </div>
          <div>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kuliner Cafe</div>
            <div class="text-sm font-bold text-slate-900 mt-0.5">Rice N Noodle</div>
            <div class="text-xs text-slate-500">36 pilihan menu &amp; add-ons</div>
          </div>
        </div>
      </div>
    </section>

    <!-- VIDEO TOUR SPOTLIGHT -->
    <section id="video-tur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
      <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-7 bg-slate-950 relative">
          <div class="video-frame aspect-video w-full h-full">
            <iframe src="https://www.youtube.com/embed/Bw1p4LMlDPw" title="Gamehunt" allowfullscreen></iframe>
          </div>
        </div>
        <div class="lg:col-span-5 p-6 sm:p-9 flex flex-col justify-center">
          <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-blue-700 mb-2">
            <i data-lucide="play-circle" class="w-4 h-4"></i>
            <span>Jelajahi Suasana</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-3">
            Intip Keseruan Gamehunt Station Sebelum Berkunjung
          </h2>
          <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-6">
            Tonton video tur resmi kami untuk melihat langsung kenyamanan area Reguler, bean bag Semi VIP, hingga private room VVIP dan Ultimate berlayar 65&quot; Mini LED dengan Dolby Atmos.
          </p>
          <div class="space-y-2.5 text-sm text-slate-700 mb-6">
            <div class="flex items-center gap-2.5">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
              <span>Full AC, layar QLED 4K 43&quot;–55&quot; &amp; Mini LED 65&quot;</span>
            </div>
            <div class="flex items-center gap-2.5">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
              <span>Bonus Free Drink &amp; Free French Fries untuk paket VVIP/Ultimate</span>
            </div>
            <div class="flex items-center gap-2.5">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
              <span>Bisa pesan makanan &amp; rental konsol sekaligus dalam satu transaksi</span>
            </div>
          </div>
          <div class="flex flex-wrap gap-2.5">
            <a href="https://wa.me/6285168120217" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">
              <i data-lucide="message-circle" class="w-4 h-4"></i>
              <span>0851-6812-0217</span>
            </a>
            <a href="https://instagram.com/gamehuntstation" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-semibold px-4 py-2.5 rounded-xl transition">
              <i data-lucide="instagram" class="w-4 h-4"></i>
              <span>@gamehuntstation</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- RENTAL CONSOLE ZONES -->
    <section id="rental" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 sm:pb-20">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
          <div class="text-xs font-bold uppercase tracking-wider text-amber-700 mb-1">Paket Rental Konsol</div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pilih Zona Bermain Favoritmu</h2>
          <p class="text-sm sm:text-base text-slate-600 mt-1">Pilih durasi pada setiap kartu untuk melihat harga promo dan bonus langsung, lalu tambahkan ke pesanan.</p>
        </div>
        <div id="console-filters" class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1"></div>
      </div>

      <div id="console-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6"></div>
      <p class="text-xs text-slate-500 mt-4">
        *Harga sesuai pricelist resmi Gamehunt Station. Khusus paket PS4 Pro 5 Jam tercantum Rp 32.000 (normal Rp 35.000) pada poster; silakan konfirmasi ulang di kasir jika ada pembaruan tarif.
      </p>
    </section>

    <!-- CULINARY SECTION: RICE N NOODLE -->
    <section id="kuliner" class="bg-slate-100/70 border-y border-slate-200/80 py-14 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Culinary Banner -->
        <div class="rounded-3xl overflow-hidden bg-white border border-slate-200/80 shadow-sm grid grid-cols-1 lg:grid-cols-12 mb-10">
          <div class="lg:col-span-5 relative min-h-[220px] flex flex-col items-center justify-center p-8 text-center text-white" style="background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 60%, #0f172a 100%);">
            <div class="w-16 h-16 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center mb-3 shadow-sm">
              <i data-lucide="utensils" class="w-8 h-8 text-amber-300"></i>
            </div>
            <div class="text-xl font-extrabold tracking-tight">RICE N NOODLE</div>
            <div class="text-xs font-medium text-blue-100 mt-1">Rice Bowl · Ramen · Noodle · Snacks</div>
          </div>
          <div class="lg:col-span-7 p-6 sm:p-9 flex flex-col justify-center">
            <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-blue-700 mb-1.5">
              <i data-lucide="utensils-crossed" class="w-4 h-4"></i>
              <span>Kuliner Gamehunt</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Rice N Noodle Menu</h2>
            <p class="text-sm sm:text-base text-slate-600 mb-5">
              Pesan rice bowl hangat, mie goreng &amp; kuah special, ramen bertopping katsu/karaage, hingga camilan berbagi langsung ke mejamu saat main konsol.
            </p>
            <div class="relative max-w-md">
              <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
              <input id="menu-search" type="text" placeholder="Cari menu, mis. Katsu, Ramen, Wings, Cireng..." oninput="renderMenuGrid()" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none text-sm transition" />
            </div>
          </div>
        </div>

        <!-- Menu Category Tabs -->
        <div id="menu-filters" class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-2 mb-6"></div>

        <!-- Menu Grid -->
        <div id="menu-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>
        <div id="menu-empty" class="hidden text-center py-12 bg-white rounded-2xl border border-dashed border-slate-300">
          <i data-lucide="search-x" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
          <div class="font-semibold text-slate-700">Menu tidak ditemukan</div>
          <p class="text-sm text-slate-500 mt-1">Coba kata kunci lain atau pilih kategori Semua.</p>
        </div>
      </div>
    </section>

    <!-- TESTIMONI & GALERI PENGUNJUNG -->
    <section id="testimoni" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 pb-4">
      <div class="mb-8">
        <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-amber-700 mb-1">
          <i data-lucide="camera" class="w-4 h-4"></i>
          <span>Galeri &amp; Testimoni Pengunjung</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Momen Asli di Gamehunt Station</h2>
        <p class="text-sm sm:text-base text-slate-600 mt-1">Dokumentasi nyata pengunjung yang bermain konsol sambil menikmati hidangan Rice N Noodle. Klik foto untuk memperbesar.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <button type="button" onclick="openLightbox('assets/testi_1.jpg', 'Sesi main co-op ditemani semangkuk mie &amp; minuman di meja')" class="group text-left bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden card-hover focus:outline-none focus:ring-2 focus:ring-blue-600">
          <div class="aspect-[4/3] bg-slate-200 overflow-hidden">
            <img src="assets/testi_1.jpg" alt="Pengunjung bermain konsol sambil memesan mie dan minuman" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
          </div>
          <div class="p-3.5">
            <div class="text-xs font-bold text-slate-900">Main &amp; Kuliner Bareng</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Game co-op layar lebar + pesanan meja</div>
          </div>
        </button>

        <button type="button" onclick="openLightbox('assets/testi_2.jpg', 'Menikmati sajian Rice N Noodle tepat di depan layar konsol')" class="group text-left bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden card-hover focus:outline-none focus:ring-2 focus:ring-blue-600">
          <div class="aspect-[4/3] bg-slate-200 overflow-hidden">
            <img src="assets/testi_2.jpg" alt="Pengunjung menikmati semangkuk mie di station Gamehunt" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
          </div>
          <div class="p-3.5">
            <div class="text-xs font-bold text-slate-900">Noodle di Depan Layar</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Nyaman makan langsung saat istirahat game</div>
          </div>
        </button>

        <button type="button" onclick="openLightbox('assets/testi_3.jpg', 'Area sofa nyaman dengan meja menu Rice N Noodle di Station 7')" class="group text-left bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden card-hover focus:outline-none focus:ring-2 focus:ring-blue-600">
          <div class="aspect-[4/3] bg-slate-200 overflow-hidden">
            <img src="assets/testi_3.jpg" alt="Pengunjung bermain di sofa Station 7 Gamehunt Station" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
          </div>
          <div class="p-3.5">
            <div class="text-xs font-bold text-slate-900">Station 7 Nyaman</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Sofa empuk &amp; daftar menu di setiap meja</div>
          </div>
        </button>

        <button type="button" onclick="openLightbox('assets/testi_4.jpg', 'Suasana fokus bermain di ruang ber-AC Gamehunt Station')" class="group text-left bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden card-hover focus:outline-none focus:ring-2 focus:ring-blue-600">
          <div class="aspect-[4/3] bg-slate-200 overflow-hidden">
            <img src="assets/testi_4.jpg" alt="Suasana bermain game di ruang Gamehunt Station" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
          </div>
          <div class="p-3.5">
            <div class="text-xs font-bold text-slate-900">Suasana Santai &amp; Fokus</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Ruang privat nyaman untuk mabar</div>
          </div>
        </button>
      </div>
    </section>

    <!-- CALLOUT: DATABASE SIMULATION INFO -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
      <div class="bg-blue-700 rounded-3xl p-6 sm:p-10 text-white flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 shadow-lg">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-amber-300 mb-2">
            <i data-lucide="database" class="w-4 h-4"></i>
            <span>Panel Database &amp; Export SQL</span>
          </div>
          <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-2">Semua Pesanan Tersimpan Otomatis di Database</h3>
          <p class="text-blue-100 text-sm sm:text-base leading-relaxed">
            Buka halaman Database untuk melihat riwayat transaksi booking konsol &amp; makanan, mengubah status pesanan, menambah menu baru, serta mengunduh file <code class="bg-white/15 px-1.5 py-0.5 rounded text-white">gamehunt_db.sql</code> untuk kebutuhan tugas.
          </p>
        </div>
        <button type="button" onclick="switchView('admin')" class="shrink-0 inline-flex items-center gap-2 bg-white text-blue-800 hover:bg-amber-300 hover:text-slate-950 font-bold text-sm px-6 py-3 rounded-xl shadow transition">
          <i data-lucide="lock" class="w-4 h-4"></i>
          <span id="callout-db-label">Login Admin untuk Database</span>
        </button>
      </div>
    </section>
  </main>

  <!-- MAIN VIEW 2: DATABASE & ADMIN DASHBOARD -->
  <section id="view-admin" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 min-h-[75vh]">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
      <div>
        <button type="button" onclick="switchView('wisata')" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-700 hover:text-blue-900 mb-2">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          <span>Kembali ke Halaman Wisata</span>
        </button>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Database Gamehunt Station</h1>
        <p class="text-sm text-slate-600 mt-1">Terhubung langsung ke database <strong>MySQL (<code>gamehunt_station</code>)</strong> melalui <code>api.php</code> (khusus Admin).</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <button type="button" onclick="downloadSQL()" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">
          <i data-lucide="file-code-2" class="w-4 h-4"></i>
          <span>Export SQL</span>
        </button>
        <button type="button" onclick="downloadJSON()" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 text-sm font-semibold px-4 py-2.5 rounded-xl transition">
          <i data-lucide="download" class="w-4 h-4"></i>
          <span>Export JSON</span>
        </button>
        <button type="button" onclick="syncFromMySQL()" class="inline-flex items-center gap-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">
          <i data-lucide="refresh-cw" class="w-4 h-4"></i>
          <span>Refresh MySQL</span>
        </button>
      </div>
    </div>

    <!-- KPI Cards -->
    <div id="admin-kpi" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6"></div>

    <!-- Sub Tabs -->
    <div class="flex items-center gap-2 border-b border-slate-200 mb-6 overflow-x-auto no-scrollbar">
      <button type="button" id="tab-orders" onclick="switchAdminTab('orders')" class="px-4 py-3 text-sm font-bold border-b-2 border-blue-700 text-blue-700 whitespace-nowrap">Tabel Pesanan</button>
      <button type="button" id="tab-menu" onclick="switchAdminTab('menu')" class="px-4 py-3 text-sm font-semibold border-b-2 border-transparent text-slate-600 hover:text-slate-900 whitespace-nowrap">Kelola Menu (CRUD)</button>
      <button type="button" id="tab-sql" onclick="switchAdminTab('sql')" class="px-4 py-3 text-sm font-semibold border-b-2 border-transparent text-slate-600 hover:text-slate-900 whitespace-nowrap">Skema MySQL (.sql)</button>
    </div>

    <!-- TAB: ORDERS -->
    <div id="admin-panel-orders">
      <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div id="order-status-filters" class="flex items-center gap-2 overflow-x-auto no-scrollbar"></div>
      </div>
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
              <tr>
                <th class="px-4 py-3 font-semibold">Kode &amp; Waktu</th>
                <th class="px-4 py-3 font-semibold">Pelanggan</th>
                <th class="px-4 py-3 font-semibold">Tipe / Jadwal</th>
                <th class="px-4 py-3 font-semibold">Rincian Item</th>
                <th class="px-4 py-3 font-semibold">Total</th>
                <th class="px-4 py-3 font-semibold">Status</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
              </tr>
            </thead>
            <tbody id="orders-tbody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
        <div id="orders-empty" class="hidden text-center py-12 px-4">
          <i data-lucide="inbox" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
          <div class="font-semibold text-slate-700">Belum ada transaksi tersimpan</div>
          <p class="text-sm text-slate-500 mt-1">Coba lakukan pemesanan makanan atau booking konsol dari halaman utama.</p>
          <button type="button" onclick="switchView('wisata'); navigateSection('rental');" class="mt-4 inline-flex items-center gap-2 bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-blue-800 transition">
            <span>Buat Pesanan Pertama</span>
          </button>
        </div>
      </div>
    </div>

    <!-- TAB: MENU CRUD -->
    <div id="admin-panel-menu" class="hidden space-y-6">
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6">
        <h3 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
          <i data-lucide="plus-circle" class="w-4 h-4 text-blue-700"></i>
          <span>Tambah Menu Baru ke Tabel <code>menu_items</code></span>
        </h3>
        <form id="add-menu-form" onsubmit="handleAddMenu(event)" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
          <input id="new-menu-name" type="text" required placeholder="Nama menu (mis. Matcha Latte)" class="lg:col-span-2 px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none" />
          <select id="new-menu-cat" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-blue-600 outline-none">
            <option value="Rice Bowl">Rice Bowl</option>
            <option value="Ramen">Ramen</option>
            <option value="Noodle">Noodle</option>
            <option value="Snacks">Snacks</option>
            <option value="Add-ons">Add-ons</option>
          </select>
          <input id="new-menu-price" type="number" min="1000" step="500" required placeholder="Harga (Rp)" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none" />
          <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm rounded-xl px-4 py-2.5 transition">Simpan Menu</button>
        </form>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
              <tr>
                <th class="px-4 py-3 font-semibold">ID</th>
                <th class="px-4 py-3 font-semibold">Nama Menu</th>
                <th class="px-4 py-3 font-semibold">Kategori</th>
                <th class="px-4 py-3 font-semibold">Harga</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
              </tr>
            </thead>
            <tbody id="admin-menu-tbody" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- TAB: SQL SCHEMA PREVIEW -->
    <div id="admin-panel-sql" class="hidden">
      <div class="bg-slate-900 text-slate-100 rounded-2xl border border-slate-800 overflow-hidden shadow-sm">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-800 bg-slate-950/60">
          <div class="flex items-center gap-2 text-xs font-mono text-slate-300">
            <i data-lucide="file-code-2" class="w-4 h-4 text-amber-400"></i>
            <span>gamehunt_db.sql (MySQL / MariaDB — XAMPP / Laragon)</span>
          </div>
          <div class="flex items-center gap-2">
            <button type="button" onclick="copySQL()" class="inline-flex items-center gap-1.5 text-xs font-semibold bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-lg transition">
              <i data-lucide="copy" class="w-3.5 h-3.5"></i>
              <span>Salin SQL</span>
            </button>
            <button type="button" onclick="downloadSQL()" class="inline-flex items-center gap-1.5 text-xs font-semibold bg-blue-600 hover:bg-blue-500 px-3 py-1.5 rounded-lg transition">
              <i data-lucide="download" class="w-3.5 h-3.5"></i>
              <span>Unduh .sql</span>
            </button>
          </div>
        </div>
        <pre id="sql-preview" class="p-4 sm:p-5 text-xs font-mono leading-relaxed overflow-x-auto max-h-[520px] text-emerald-200"></pre>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-slate-950 text-slate-300 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
      <div>
        <div class="flex items-center gap-2.5 mb-3">
          <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center">
            <i data-lucide="gamepad-2" class="w-5 h-5"></i>
          </div>
          <div>
            <div class="font-extrabold text-white text-base tracking-tight">GAMEHUNT STATION</div>
            <div class="text-xs text-slate-400">Gaming Lounge &amp; Rice N Noodle</div>
          </div>
        </div>
        <p class="text-sm text-slate-400 leading-relaxed">
          Destinasi nongkrong, rental konsol PlayStation &amp; Nintendo, serta kuliner Rice N Noodle nyaman ber-AC di Majalengka Kulon.
        </p>
      </div>

      <div>
        <div class="text-sm font-bold text-white mb-3">Lokasi &amp; Jam Buka</div>
        <ul class="space-y-2 text-sm text-slate-400">
          <li class="flex items-start gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 text-amber-400 mt-0.5 shrink-0"></i>
            <span>Jl. Kh. Abdul Halim, Majalengka Kulon (sebrang SMPN 4 Majalengka)</span>
          </li>
          <li class="flex items-center gap-2">
            <i data-lucide="clock" class="w-4 h-4 text-emerald-400 shrink-0"></i>
            <span>Open Everyday (Reservasi / On The Spot)</span>
          </li>
        </ul>
      </div>

      <div>
        <div class="text-sm font-bold text-white mb-3">Hubungi Kami</div>
        <ul class="space-y-2 text-sm text-slate-400">
          <li>
            <a href="https://wa.me/6285168120217" target="_blank" rel="noopener" class="inline-flex items-center gap-2 hover:text-white transition">
              <i data-lucide="phone" class="w-4 h-4 text-emerald-400"></i>
              <span>0851-6812-0217</span>
            </a>
          </li>
          <li>
            <a href="https://instagram.com/gamehuntstation" target="_blank" rel="noopener" class="inline-flex items-center gap-2 hover:text-white transition">
              <i data-lucide="instagram" class="w-4 h-4 text-pink-400"></i>
              <span>@gamehuntstation</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="border-t border-slate-800/80 py-4 text-center text-xs text-slate-500">
      © 2026 Gamehunt Station Majalengka · Template Web Wisata &amp; Pemesanan Terpadu
    </div>
  </footer>

  <!-- CART & CHECKOUT DRAWER -->
  <div id="cart-drawer" class="hidden fixed inset-0 z-50 flex justify-end modal-backdrop" onclick="if(event.target===this) closeCart()">
    <div class="w-full max-w-md bg-white h-full shadow-2xl flex flex-col drawer-enter">
      <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <div>
          <h3 class="font-extrabold text-slate-900 text-lg">Keranjang Pesanan</h3>
          <p class="text-xs text-slate-500">Gabungan rental konsol &amp; kuliner</p>
        </div>
        <button type="button" onclick="closeCart()" aria-label="Tutup keranjang" class="w-9 h-9 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-600">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <div class="flex-1 overflow-y-auto px-5 py-4 space-y-5">
        <div id="cart-items-list" class="space-y-3"></div>
        <div id="cart-empty" class="text-center py-10">
          <i data-lucide="shopping-cart" class="w-10 h-10 text-slate-300 mx-auto mb-2"></i>
          <div class="font-semibold text-slate-700">Keranjang masih kosong</div>
          <p class="text-xs text-slate-500 mt-1">Pilih zona konsol atau menu Rice N Noodle terlebih dahulu.</p>
        </div>

        <!-- Checkout Form -->
        <form id="checkout-form" onsubmit="handleCheckout(event)" class="hidden space-y-3 pt-4 border-t border-slate-200">
          <h4 class="text-sm font-bold text-slate-900">Detail Pemesanan / Reservasi</h4>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Pelanggan *</label>
            <input id="cust-name" type="text" required placeholder="Contoh: Rafi Pratama" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-600 outline-none" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">No. WhatsApp *</label>
            <input id="cust-phone" type="tel" required placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-600 outline-none" />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe Pesanan</label>
              <select id="order-type" onchange="toggleBookingFields()" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-blue-600 outline-none">
                <option value="Main di Tempat">Main di Tempat (OTS)</option>
                <option value="Reservasi Room">Reservasi Room</option>
                <option value="Takeaway">Takeaway Makanan</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Pembayaran</label>
              <select id="payment-method" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-blue-600 outline-none">
                <option value="Bayar di Kasir">Bayar di Kasir</option>
                <option value="QRIS">QRIS</option>
                <option value="Transfer Bank">Transfer Bank</option>
              </select>
            </div>
          </div>
          <div id="booking-time-fields" class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
              <input id="booking-date" type="date" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-600 outline-none" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Mulai</label>
              <input id="booking-time" type="time" value="15:00" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-600 outline-none" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan (Opsional)</label>
            <textarea id="order-note" rows="2" placeholder="Mis. Level pedas, minta 2 stik PS5, atau antar ke Room 2" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:border-blue-600 outline-none resize-none"></textarea>
          </div>
        </form>
      </div>

      <div id="cart-footer" class="hidden px-5 py-4 border-t border-slate-200 bg-slate-50 space-y-3">
        <div class="flex items-center justify-between text-sm text-slate-600">
          <span>Subtotal Rental</span>
          <span id="subtotal-rental" class="font-semibold text-slate-800">Rp 0</span>
        </div>
        <div class="flex items-center justify-between text-sm text-slate-600">
          <span>Subtotal Makanan</span>
          <span id="subtotal-food" class="font-semibold text-slate-800">Rp 0</span>
        </div>
        <div class="flex items-center justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-200">
          <span>Total Pembayaran</span>
          <span id="cart-total" class="text-blue-700">Rp 0</span>
        </div>
        <button type="submit" form="checkout-form" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm py-3 rounded-xl shadow transition flex items-center justify-center gap-2">
          <i data-lucide="check-circle" class="w-4 h-4"></i>
          <span>Simpan Pesanan ke Database</span>
        </button>
      </div>
    </div>
  </div>

  <!-- RECEIPT MODAL -->
  <div id="receipt-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop" onclick="if(event.target===this) closeReceipt()">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden toast-enter">
      <div class="bg-blue-700 text-white px-6 py-5 text-center">
        <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center mx-auto mb-2">
          <i data-lucide="receipt" class="w-6 h-6"></i>
        </div>
        <h3 class="font-extrabold text-lg">Struk Pesanan Tersimpan</h3>
        <p id="receipt-code" class="text-xs text-blue-100 font-mono mt-0.5"></p>
      </div>
      <div id="receipt-body" class="p-6 space-y-4 max-h-[60vh] overflow-y-auto text-sm"></div>
      <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex gap-2">
        <button type="button" id="receipt-db-btn" onclick="closeReceipt(); switchView('admin');" class="hidden flex-1 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold text-sm py-2.5 rounded-xl transition">Lihat di Database</button>
        <button type="button" onclick="closeReceipt()" class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm py-2.5 rounded-xl transition">Selesai</button>
      </div>
    </div>
  </div>

  <!-- CONFIRM RESET MODAL -->
  <div id="reset-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop" onclick="if(event.target===this) closeConfirmReset()">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl toast-enter">
      <h3 class="font-bold text-slate-900 text-lg mb-2">Reset Database ke Default?</h3>
      <p class="text-sm text-slate-600 mb-5">Semua pesanan dan perubahan menu di browser akan dihapus lalu dikembalikan ke data awal poster Gamehunt Station.</p>
      <div class="flex gap-2 justify-end">
        <button type="button" onclick="closeConfirmReset()" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200">Batal</button>
        <button type="button" onclick="confirmResetDatabase()" class="px-4 py-2 rounded-xl text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700">Ya, Reset</button>
      </div>
    </div>
  </div>

  <!-- LIGHTBOX MODAL -->
  <div id="lightbox-modal" class="hidden fixed inset-0 z-[55] flex items-center justify-center p-4 modal-backdrop" onclick="if(event.target===this) closeLightbox()">
    <div class="relative max-w-3xl w-full bg-slate-950 rounded-2xl overflow-hidden shadow-2xl border border-white/10 toast-enter">
      <button type="button" onclick="closeLightbox()" aria-label="Tutup foto" class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-black/60 hover:bg-black/80 text-white flex items-center justify-center transition">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
      <img id="lightbox-img" src="" alt="Foto testimoni" class="w-full max-h-[78vh] object-contain bg-slate-950" />
      <div id="lightbox-caption" class="px-5 py-3 text-sm text-slate-200 bg-slate-900 border-t border-white/10"></div>
    </div>
  </div>

  <!-- LOGIN ADMIN / GUEST MODAL -->
  <div id="login-modal" class="hidden fixed inset-0 z-[55] flex items-center justify-center p-4 modal-backdrop" onclick="if(event.target===this) closeLoginModal()">
    <div class="bg-white rounded-3xl max-w-sm w-full shadow-2xl overflow-hidden toast-enter">
      <div class="bg-slate-900 text-white px-6 py-5 flex items-center justify-between">
        <div>
          <h3 class="font-extrabold text-lg leading-tight">Masuk ke Gamehunt</h3>
          <p class="text-xs text-slate-300 mt-0.5">Pilih akses Admin (Database) atau Guest (Pesan)</p>
        </div>
        <button type="button" onclick="closeLoginModal()" aria-label="Tutup" class="w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="login-form" onsubmit="handleAdminLogin(event)" class="p-6 space-y-4">
        <div id="login-error" class="hidden text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-3 py-2"></div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Username Admin</label>
          <input id="login-username" type="text" required placeholder="admin" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-600 outline-none" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
          <input id="login-password" type="password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-600 outline-none" />
        </div>
        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm py-2.5 rounded-xl shadow transition flex items-center justify-center gap-2">
          <i data-lucide="shield-check" class="w-4 h-4"></i>
          <span>Login sebagai Admin</span>
        </button>

        <div class="relative flex items-center py-1">
          <div class="flex-grow border-t border-slate-200"></div>
          <span class="px-3 text-[11px] font-semibold text-slate-400 uppercase">atau</span>
          <div class="flex-grow border-t border-slate-200"></div>
        </div>

        <button type="button" onclick="continueAsGuest()" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-sm py-2.5 rounded-xl transition flex items-center justify-center gap-2">
          <i data-lucide="user" class="w-4 h-4"></i>
          <span>Lanjut sebagai Guest (Pelanggan)</span>
        </button>

        <p class="text-[11px] text-slate-500 text-center pt-1">
          Akun default: <code>admin</code> / <code>admin123</code>
        </p>
      </form>
    </div>
  </div>

  <!-- TOAST CONTAINER -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-[60] flex flex-col gap-2 pointer-events-none"></div>

  <script>
    // =========================================================================
    // GROUNDED DEFAULT DATABASE (FROM OFFICIAL GAMEHUNT STATION POSTERS)
    // =========================================================================
    const STORAGE_KEY = 'gamehunt_station_db_v1';

    const IMG_REGULAR = '';
    const IMG_VVIP = '';

    const DEFAULT_CONSOLES = [
      {
        id: 'con-ps3',
        name: 'PS3',
        tier: 'REGULER',
        display: 'REG - QLED 4K 43"',
        badgeColor: 'slate',
        image: IMG_REGULAR,
        bookingMode: 'OTS',
        features: ['Sofa', 'Smoking Area', 'Full AC', 'Full Games'],
        packages: [
          { hours: 1, price: 7000, normalPrice: 7000, bonus: '' },
          { hours: 2, price: 14000, normalPrice: 14000, bonus: '' },
          { hours: 3, price: 20000, normalPrice: 21000, bonus: '' },
          { hours: 5, price: 32000, normalPrice: 35000, bonus: '' }
        ]
      },
      {
        id: 'con-ps4pro',
        name: 'PS4 Pro',
        tier: 'REGULER',
        display: 'REG - QLED 4K 43"',
        badgeColor: 'slate',
        image: IMG_REGULAR,
        bookingMode: 'OTS',
        features: ['Sofa', 'Smoking Area', 'Full AC', 'Full Games'],
        packages: [
          { hours: 1, price: 10000, normalPrice: 10000, bonus: '' },
          { hours: 2, price: 20000, normalPrice: 20000, bonus: '' },
          { hours: 3, price: 29000, normalPrice: 30000, bonus: '' },
          { hours: 5, price: 32000, normalPrice: 35000, bonus: '' }
        ]
      },
      {
        id: 'con-ps5-semi',
        name: 'PS5',
        tier: 'SEMI VIP',
        display: 'REG - QLED 4K 43"',
        badgeColor: 'blue',
        image: IMG_REGULAR,
        bookingMode: 'OTS',
        features: ['Full AC', 'Vape Only Area', 'Soundbar', 'Bean Bag', 'Exclusive Games'],
        packages: [
          { hours: 1, price: 23000, normalPrice: 23000, bonus: '' },
          { hours: 2, price: 46000, normalPrice: 46000, bonus: '' },
          { hours: 3, price: 68000, normalPrice: 69000, bonus: '' },
          { hours: 5, price: 110000, normalPrice: 115000, bonus: '' }
        ]
      },
      {
        id: 'con-vvip',
        name: 'PS5 + Nintendo',
        tier: 'VVIP ROOM',
        display: 'PREM - QLED 4K 55"',
        badgeColor: 'amber',
        image: IMG_VVIP,
        bookingMode: 'RESERVASI / OTS',
        features: ['Big Room', 'Full AC', 'Soundbar Dolby Atmos', 'Sofa Recliner 2 Seater', 'Netflix', 'Exclusive Online Games'],
        packages: [
          { hours: 1, price: 40000, normalPrice: 40000, bonus: '' },
          { hours: 2, price: 75000, normalPrice: 80000, bonus: 'Free Drink' },
          { hours: 3, price: 110000, normalPrice: 120000, bonus: '' },
          { hours: 4, price: 145000, normalPrice: 160000, bonus: 'Free French Fries' }
        ]
      },
      {
        id: 'con-ultimate',
        name: 'PS5 + Nintendo',
        tier: 'ULTIMATE ROOM',
        display: 'PREM - MINI LED 4K 65"',
        badgeColor: 'amber',
        image: IMG_VVIP,
        bookingMode: 'RESERVASI / OTS',
        features: ['Big Room', 'Full AC', 'Soundbar Dolby Atmos', 'Sofa Recliner 3 Seater', 'Netflix', 'Exclusive Online Games'],
        packages: [
          { hours: 1, price: 50000, normalPrice: 50000, bonus: '' },
          { hours: 2, price: 95000, normalPrice: 100000, bonus: 'Free Drink' },
          { hours: 3, price: 140000, normalPrice: 150000, bonus: '' },
          { hours: 4, price: 185000, normalPrice: 200000, bonus: 'Free French Fries' }
        ]
      }
    ];

    const DEFAULT_MENU = [
      // Rice Bowl
      { id: 1, name: 'Nasi Telor Ceplok Kecap', category: 'Rice Bowl', price: 14000, desc: '', favorite: true },
      { id: 2, name: 'Nasi Telor Orak Arik Sosis', category: 'Rice Bowl', price: 17000, desc: '', favorite: false },
      { id: 3, name: 'Nasi Rolade Asam Manis', category: 'Rice Bowl', price: 17000, desc: '', favorite: false },
      { id: 4, name: 'Nasi Katsu Mayo', category: 'Rice Bowl', price: 18000, desc: '', favorite: false },
      { id: 5, name: 'Nasi Katsu Teriyaki / BBQ', category: 'Rice Bowl', price: 20000, desc: '', favorite: true },
      { id: 6, name: 'Nasi Karaage Mayo', category: 'Rice Bowl', price: 18000, desc: '', favorite: false },
      { id: 7, name: 'Nasi Karaage Teriyaki / BBQ', category: 'Rice Bowl', price: 20000, desc: '', favorite: true },
      // Ramen with Topping
      { id: 8, name: 'Ramen Kuah Katsu', category: 'Ramen', price: 20000, desc: 'Ramen with Topping', favorite: false },
      { id: 9, name: 'Ramen Goreng Katsu', category: 'Ramen', price: 20000, desc: 'Ramen with Topping', favorite: false },
      { id: 10, name: 'Ramen Kuah Karaage', category: 'Ramen', price: 21000, desc: 'Ramen with Topping', favorite: false },
      { id: 11, name: 'Ramen Goreng Karaage', category: 'Ramen', price: 21000, desc: 'Ramen with Topping', favorite: false },
      // Noodle
      { id: 12, name: 'Mie Goreng Special', category: 'Noodle', price: 15000, desc: 'Topping sayur, kornet, telor', favorite: true },
      { id: 13, name: 'Mie Goreng Telor', category: 'Noodle', price: 11000, desc: '', favorite: false },
      { id: 14, name: 'Mie Goreng Polos', category: 'Noodle', price: 8000, desc: '', favorite: false },
      { id: 15, name: 'Mie Kuah Special', category: 'Noodle', price: 15000, desc: 'Topping sayur, kornet, telor', favorite: true },
      { id: 16, name: 'Mie Kuah Telor', category: 'Noodle', price: 11000, desc: '', favorite: false },
      { id: 17, name: 'Mie Kuah Polos', category: 'Noodle', price: 8000, desc: '', favorite: false },
      { id: 18, name: 'Ramen Kuah Telor', category: 'Noodle', price: 12000, desc: '', favorite: false },
      { id: 19, name: 'Ramen Kering Telor', category: 'Noodle', price: 12000, desc: '', favorite: false },
      { id: 20, name: 'Ramen Kuah Polos', category: 'Noodle', price: 9000, desc: '', favorite: false },
      { id: 21, name: 'Ramen Kering Polos', category: 'Noodle', price: 9000, desc: '', favorite: false },
      // Snacks
      { id: 22, name: 'Spicy Chicken Wings', category: 'Snacks', price: 30000, desc: '', favorite: true },
      { id: 23, name: 'Mini Burger Kentang', category: 'Snacks', price: 20000, desc: '', favorite: true },
      { id: 24, name: 'Mix Platter Party', category: 'Snacks', price: 37000, desc: '', favorite: false },
      { id: 25, name: 'Mix Platter Small', category: 'Snacks', price: 20000, desc: '', favorite: false },
      { id: 26, name: 'Kentang Goreng Party', category: 'Snacks', price: 21000, desc: '', favorite: false },
      { id: 27, name: 'Kentang Goreng Small', category: 'Snacks', price: 13000, desc: '', favorite: false },
      { id: 28, name: 'Kentang & Nugget', category: 'Snacks', price: 15000, desc: '', favorite: false },
      { id: 29, name: 'Kentang & Sosis', category: 'Snacks', price: 15000, desc: '', favorite: false },
      { id: 30, name: 'Cireng Rujak', category: 'Snacks', price: 15000, desc: '', favorite: false },
      { id: 31, name: 'Mini Bakpao Ayam (6pcs)', category: 'Snacks', price: 10000, desc: '', favorite: false },
      { id: 32, name: 'Mini Bakpao Cokelat (6pcs)', category: 'Snacks', price: 10000, desc: '', favorite: false },
      // Add-ons
      { id: 33, name: 'Telor', category: 'Add-ons', price: 5000, desc: 'Add-on', favorite: false },
      { id: 34, name: 'Kornet', category: 'Add-ons', price: 4000, desc: 'Add-on', favorite: false },
      { id: 35, name: 'Nasi', category: 'Add-ons', price: 5000, desc: 'Add-on', favorite: false },
      { id: 36, name: 'Chili Oil', category: 'Add-ons', price: 2000, desc: 'Add-on', favorite: false }
    ];

    // =========================================================================
    // STATE & LOCALSTORAGE PERSISTENCE
    // =========================================================================
    let db = {
      consoles: structuredClone(DEFAULT_CONSOLES),
      menu: structuredClone(DEFAULT_MENU),
      orders: [],
      nextMenuId: 37
    };

    let selectedDuration = {};
    let cart = [];
    let activeConsoleFilter = 'Semua';
    let activeMenuFilter = 'Semua';
    let activeOrderFilter = 'Semua';
    let activeAdminTab = 'orders';

    function loadDB() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (raw) {
          const parsed = JSON.parse(raw);
          if (parsed && Array.isArray(parsed.menu) && Array.isArray(parsed.orders)) {
            db.consoles = Array.isArray(parsed.consoles) ? parsed.consoles : structuredClone(DEFAULT_CONSOLES);
            db.menu = parsed.menu;
            db.orders = parsed.orders;
            db.nextMenuId = parsed.nextMenuId || (Math.max(0, ...db.menu.map(m => m.id)) + 1);
          }
        }
      } catch (e) {
        console.warn('localStorage unavailable, using in-memory DB');
      }
      db.consoles.forEach(c => {
        if (selectedDuration[c.id] === undefined) {
          selectedDuration[c.id] = 0;
        }
      });
    }

    function saveDB() {
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(db));
      } catch (e) {
        // fail gracefully
      }
    }

    function formatRp(num) {
      return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function escapeHtml(str) {
      return String(str || '').replace(/[&<>"']/g, s => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
      }[s]));
    }

    function showToast(msg, type = 'success') {
      const container = document.getElementById('toast-container');
      const el = document.createElement('div');
      const colors = type === 'error'
        ? 'bg-rose-600 text-white'
        : type === 'info'
        ? 'bg-slate-900 text-white'
        : 'bg-emerald-600 text-white';
      el.className = `toast-enter pointer-events-auto px-4 py-2.5 rounded-xl shadow-lg text-sm font-semibold flex items-center gap-2 ${colors}`;
      el.innerHTML = `<span>${escapeHtml(msg)}</span>`;
      container.appendChild(el);
      setTimeout(() => el.remove(), 2600);
    }

    // =========================================================================
    // NAVIGATION & VIEWS
    // =========================================================================
    // =========================================================================
    // AUTH & ROLE ACCESS CONTROL (ADMIN vs GUEST)
    // =========================================================================
    let currentUser = { username: 'guest', name: 'Pengunjung (Guest)', role: 'guest' };

    function isAdmin() {
      return currentUser && currentUser.role === 'admin';
    }

    function updateAuthUI() {
      const admin = isAdmin();
      const pill = document.getElementById('user-role-pill');
      const pillLabel = document.getElementById('user-role-label');
      const authLabel = document.getElementById('auth-btn-label');
      const mobileAuthLabel = document.getElementById('mobile-auth-label');
      const navAdminBtn = document.getElementById('nav-admin-btn');
      const mobileAdminBtn = document.getElementById('mobile-admin-btn');
      const calloutLabel = document.getElementById('callout-db-label');
      const receiptDbBtn = document.getElementById('receipt-db-btn');

      if (admin) {
        pill.className = 'hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300';
        pillLabel.textContent = 'Admin';
        authLabel.textContent = 'Logout';
        mobileAuthLabel.textContent = 'Logout (Admin)';
        navAdminBtn.classList.remove('hidden');
        mobileAdminBtn.classList.remove('hidden');
        calloutLabel.textContent = 'Buka Panel Database';
        receiptDbBtn.classList.remove('hidden');
      } else {
        pill.className = 'hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200';
        pillLabel.textContent = 'Guest';
        authLabel.textContent = 'Login Admin';
        mobileAuthLabel.textContent = 'Login Admin';
        navAdminBtn.classList.add('hidden');
        mobileAdminBtn.classList.add('hidden');
        calloutLabel.textContent = 'Login Admin untuk Database';
        receiptDbBtn.classList.add('hidden');
      }
      refreshIcons();
    }

    function handleAuthButton() {
      if (isAdmin()) {
        doLogout();
      } else {
        openLoginModal();
      }
    }

    function openLoginModal() {
      document.getElementById('login-error').classList.add('hidden');
      document.getElementById('login-form').reset();
      document.getElementById('login-modal').classList.remove('hidden');
      refreshIcons();
    }

    function closeLoginModal() {
      document.getElementById('login-modal').classList.add('hidden');
    }

    function continueAsGuest() {
      currentUser = { username: 'guest', name: 'Pengunjung (Guest)', role: 'guest' };
      updateAuthUI();
      closeLoginModal();
      switchView('wisata');
      showToast('Masuk sebagai Guest (Pelanggan)', 'info');
    }

    function doLogout() {
      currentUser = { username: 'guest', name: 'Pengunjung (Guest)', role: 'guest' };
      updateAuthUI();
      switchView('wisata');
      showToast('Berhasil logout. Kembali ke mode Guest.', 'info');
    }

    function handleAdminLogin(e) {
      e.preventDefault();
      const u = document.getElementById('login-username').value.trim();
      const p = document.getElementById('login-password').value;
      const errEl = document.getElementById('login-error');

      if (u === 'admin' && p === 'admin123') {
        currentUser = { username: 'admin', name: 'Administrator Gamehunt', role: 'admin' };
        updateAuthUI();
        closeLoginModal();
        switchView('admin');
        showToast('Login berhasil sebagai Admin!');
      } else {
        errEl.textContent = 'Username atau password admin salah.';
        errEl.classList.remove('hidden');
      }
    }

    function switchView(view) {
      const wisata = document.getElementById('view-wisata');
      const admin = document.getElementById('view-admin');
      const navAdminBtn = document.getElementById('nav-admin-btn');

      if (view === 'admin') {
        if (!isAdmin()) {
          openLoginModal();
          showToast('Silakan login sebagai Admin untuk membuka database.', 'info');
          return;
        }
        wisata.classList.add('hidden');
        admin.classList.remove('hidden');
        navAdminBtn.classList.add('bg-blue-50', 'text-blue-700');
        renderAdmin();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else {
        admin.classList.add('hidden');
        wisata.classList.remove('hidden');
        navAdminBtn.classList.remove('bg-blue-50', 'text-blue-700');
      }
      refreshIcons();
    }

    function navigateSection(id) {
      switchView('wisata');
      setTimeout(() => {
        const el = document.getElementById(id);
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 40);
    }

    function toggleMobileMenu() {
      document.getElementById('mobile-menu').classList.toggle('hidden');
    }

    function refreshIcons() {
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    }

    // =========================================================================
    // CONSOLE RENTAL RENDERING
    // =========================================================================
    function renderConsoleFilters() {
      const tiers = ['Semua', 'REGULER', 'SEMI VIP', 'VVIP ROOM', 'ULTIMATE ROOM'];
      const wrap = document.getElementById('console-filters');
      wrap.innerHTML = tiers.map(t => {
        const active = activeConsoleFilter === t;
        return `<button type="button" onclick="setConsoleFilter('${t}')" class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition ${
          active ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'
        }">${t}</button>`;
      }).join('');
    }

    function setConsoleFilter(tier) {
      activeConsoleFilter = tier;
      renderConsoleFilters();
      renderConsoleGrid();
    }

    function selectPackage(consoleId, pkgIdx) {
      selectedDuration[consoleId] = pkgIdx;
      renderConsoleGrid();
    }

    function renderConsoleGrid() {
      const list = activeConsoleFilter === 'Semua'
        ? db.consoles
        : db.consoles.filter(c => c.tier === activeConsoleFilter);

      const grid = document.getElementById('console-grid');
      grid.innerHTML = list.map(c => {
        const idx = selectedDuration[c.id] || 0;
        const pkg = c.packages[idx] || c.packages[0];
        const hasDiscount = pkg.normalPrice > pkg.price;

        const badgeStyle = c.badgeColor === 'amber'
          ? 'bg-amber-400 text-slate-950'
          : c.badgeColor === 'blue'
          ? 'bg-blue-700 text-white'
          : 'bg-slate-900 text-white';

        return `
        <article class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col card-hover">
          <div class="relative h-40 p-5 flex flex-col justify-between overflow-hidden text-white" style="background: ${
            c.badgeColor === 'amber'
              ? 'linear-gradient(135deg, #1e293b 0%, #78350f 65%, #b45309 100%)'
              : c.badgeColor === 'blue'
              ? 'linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%)'
              : 'linear-gradient(135deg, #0f172a 0%, #334155 100%)'
          };">
            <div class="flex flex-wrap items-center justify-between gap-2 relative z-10">
              <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold uppercase tracking-wide shadow-sm ${badgeStyle}">${escapeHtml(c.tier)}</span>
              ${c.bookingMode === 'RESERVASI / OTS' ? `<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white/95 text-slate-800 shadow-sm">Reservasi / OTS</span>` : ''}
            </div>
            <div class="flex items-end justify-between relative z-10">
              <div>
                <div class="text-2xl font-extrabold tracking-tight leading-none">${escapeHtml(c.name)}</div>
                <div class="text-xs font-medium text-white/80 mt-1">${escapeHtml(c.display)}</div>
              </div>
              <div class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                <i data-lucide="${c.badgeColor === 'amber' ? 'crown' : 'gamepad-2'}" class="w-6 h-6 text-white"></i>
              </div>
            </div>
          </div>

          <div class="p-5 flex-1 flex flex-col">
            <div class="text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-2">Fasilitas Zona</div>

            <div class="flex flex-wrap gap-1.5 mb-4">
              ${c.features.map(f => `<span class="text-[11px] font-medium px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">${escapeHtml(f)}</span>`).join('')}
            </div>

            <div class="mt-auto">
              <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1.5">Pilih Durasi</div>
              <div class="grid grid-cols-4 gap-1.5 mb-4">
                ${c.packages.map((p, i) => `
                  <button type="button" onclick="selectPackage('${c.id}', ${i})" class="py-2 px-1 rounded-xl text-xs font-bold border transition text-center ${
                    i === idx ? 'bg-blue-700 text-white border-blue-700 shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'
                  }">
                    ${p.hours} Jam
                  </button>
                `).join('')}
              </div>

              <div class="flex items-end justify-between gap-3 pt-3 border-t border-slate-100">
                <div>
                  ${hasDiscount ? `<div class="text-xs text-slate-400 line-through">${formatRp(pkg.normalPrice)}</div>` : ''}
                  <div class="text-xl font-extrabold text-slate-900">${formatRp(pkg.price)}</div>
                  ${pkg.bonus ? `<div class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md mt-1"><i data-lucide="gift" class="w-3 h-3"></i>${escapeHtml(pkg.bonus)}</div>` : ''}
                </div>
                <button type="button" onclick="addConsoleToCart('${c.id}', ${idx})" class="shrink-0 inline-flex items-center gap-1.5 bg-slate-900 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl transition">
                  <i data-lucide="plus" class="w-4 h-4"></i>
                  <span>Booking</span>
                </button>
              </div>
            </div>
          </div>
        </article>`;
      }).join('');
      refreshIcons();
    }

    // =========================================================================
    // MENU RICE N NOODLE RENDERING
    // =========================================================================
    function renderMenuFilters() {
      const cats = ['Semua', 'Rice Bowl', 'Ramen', 'Noodle', 'Snacks', 'Add-ons'];
      const wrap = document.getElementById('menu-filters');
      wrap.innerHTML = cats.map(cat => {
        const active = activeMenuFilter === cat;
        return `<button type="button" onclick="setMenuFilter('${cat}')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition ${
          active ? 'bg-blue-700 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'
        }">${cat}</button>`;
      }).join('');
    }

    function setMenuFilter(cat) {
      activeMenuFilter = cat;
      renderMenuFilters();
      renderMenuGrid();
    }

    function renderMenuGrid() {
      const query = (document.getElementById('menu-search').value || '').trim().toLowerCase();
      const filtered = db.menu.filter(m => {
        const matchCat = activeMenuFilter === 'Semua' || m.category === activeMenuFilter;
        const matchQ = !query || m.name.toLowerCase().includes(query) || m.category.toLowerCase().includes(query) || (m.desc || '').toLowerCase().includes(query);
        return matchCat && matchQ;
      });

      const grid = document.getElementById('menu-grid');
      const empty = document.getElementById('menu-empty');

      if (filtered.length === 0) {
        grid.innerHTML = '';
        empty.classList.remove('hidden');
        refreshIcons();
        return;
      }
      empty.classList.add('hidden');

      grid.innerHTML = filtered.map(m => {
        const cartItem = cart.find(x => x.type === 'food' && x.refId === String(m.id));
        const qty = cartItem ? cartItem.qty : 0;

        return `
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm flex flex-col justify-between gap-3 card-hover">
          <div>
            <div class="flex items-start justify-between gap-2 mb-1">
              <span class="text-[11px] font-bold uppercase tracking-wide text-blue-700">${escapeHtml(m.category)}</span>
              ${m.favorite ? `<span class="inline-flex items-center gap-1 text-[10px] font-bold bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full"><i data-lucide="star" class="w-3 h-3 fill-amber-500 text-amber-500"></i>Favorit</span>` : ''}
            </div>
            <h4 class="font-bold text-slate-900 text-sm sm:text-base leading-snug">${escapeHtml(m.name)}</h4>
            ${m.desc ? `<p class="text-xs text-slate-500 mt-0.5">${escapeHtml(m.desc)}</p>` : ''}
          </div>
          <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
            <span class="font-extrabold text-slate-900 text-base">${formatRp(m.price)}</span>
            ${qty === 0 ? `
              <button type="button" onclick="addFoodToCart(${m.id})" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-700 text-blue-700 hover:text-white text-xs font-bold px-3.5 py-2 rounded-xl transition">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Tambah</span>
              </button>
            ` : `
              <div class="inline-flex items-center gap-1.5 bg-blue-700 text-white rounded-xl p-1">
                <button type="button" onclick="updateCartQty('food-${m.id}', -1)" class="w-7 h-7 rounded-lg hover:bg-blue-600 flex items-center justify-center font-bold">-</button>
                <span class="min-w-[20px] text-center text-xs font-bold">${qty}</span>
                <button type="button" onclick="updateCartQty('food-${m.id}', 1)" class="w-7 h-7 rounded-lg hover:bg-blue-600 flex items-center justify-center font-bold">+</button>
              </div>
            `}
          </div>
        </div>`;
      }).join('');
      refreshIcons();
    }

    // =========================================================================
    // CART & CHECKOUT
    // =========================================================================
    function addConsoleToCart(consoleId, pkgIdx) {
      const c = db.consoles.find(x => x.id === consoleId);
      if (!c) return;
      const pkg = c.packages[pkgIdx] || c.packages[0];
      const cartKey = `rental-${c.id}-${pkg.hours}`;
      const existing = cart.find(x => x.key === cartKey);

      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({
          key: cartKey,
          type: 'rental',
          refId: c.id,
          title: `${c.name} (${c.tier}) — ${pkg.hours} Jam`,
          subtitle: pkg.bonus ? `Bonus: ${pkg.bonus}` : c.display,
          price: pkg.price,
          qty: 1
        });
      }
      updateCartUI();
      showToast(`${c.name} (${pkg.hours} Jam) ditambahkan`);
    }

    function addFoodToCart(menuId) {
      const m = db.menu.find(x => x.id === menuId);
      if (!m) return;
      const cartKey = `food-${m.id}`;
      const existing = cart.find(x => x.key === cartKey);
      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({
          key: cartKey,
          type: 'food',
          refId: String(m.id),
          title: m.name,
          subtitle: m.category,
          price: m.price,
          qty: 1
        });
      }
      updateCartUI();
      renderMenuGrid();
      showToast(`${m.name} ditambahkan`);
    }

    function updateCartQty(key, delta) {
      const idx = cart.findIndex(x => x.key === key);
      if (idx === -1) return;
      cart[idx].qty += delta;
      if (cart[idx].qty <= 0) cart.splice(idx, 1);
      updateCartUI();
      renderMenuGrid();
    }

    function removeCartItem(key) {
      cart = cart.filter(x => x.key !== key);
      updateCartUI();
      renderMenuGrid();
    }

    function updateCartUI() {
      const count = cart.reduce((acc, item) => acc + item.qty, 0);
      document.getElementById('cart-badge').textContent = count;

      const listEl = document.getElementById('cart-items-list');
      const emptyEl = document.getElementById('cart-empty');
      const formEl = document.getElementById('checkout-form');
      const footerEl = document.getElementById('cart-footer');

      if (cart.length === 0) {
        listEl.innerHTML = '';
        emptyEl.classList.remove('hidden');
        formEl.classList.add('hidden');
        footerEl.classList.add('hidden');
        refreshIcons();
        return;
      }

      emptyEl.classList.add('hidden');
      formEl.classList.remove('hidden');
      footerEl.classList.remove('hidden');

      let rentalSub = 0;
      let foodSub = 0;
      cart.forEach(item => {
        if (item.type === 'rental') rentalSub += item.price * item.qty;
        else foodSub += item.price * item.qty;
      });

      listEl.innerHTML = cart.map(item => `
        <div class="p-3 rounded-2xl border border-slate-200 bg-slate-50/70 flex items-start justify-between gap-3">
          <div class="min-w-0">
            <span class="inline-block text-[10px] font-bold uppercase px-2 py-0.5 rounded-full mb-1 ${
              item.type === 'rental' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800'
            }">${item.type === 'rental' ? 'Rental' : 'Kuliner'}</span>
            <div class="font-bold text-sm text-slate-900 leading-snug">${escapeHtml(item.title)}</div>
            <div class="text-xs text-slate-500">${escapeHtml(item.subtitle)}</div>
            <div class="text-sm font-extrabold text-blue-700 mt-1">${formatRp(item.price * item.qty)}</div>
          </div>
          <div class="flex flex-col items-end gap-2 shrink-0">
            <button type="button" onclick="removeCartItem('${item.key}')" aria-label="Hapus" class="text-slate-400 hover:text-rose-600">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-lg p-0.5">
              <button type="button" onclick="updateCartQty('${item.key}', -1)" class="w-6 h-6 rounded hover:bg-slate-100 font-bold text-xs">-</button>
              <span class="min-w-[18px] text-center text-xs font-bold">${item.qty}</span>
              <button type="button" onclick="updateCartQty('${item.key}', 1)" class="w-6 h-6 rounded hover:bg-slate-100 font-bold text-xs">+</button>
            </div>
          </div>
        </div>
      `).join('');

      document.getElementById('subtotal-rental').textContent = formatRp(rentalSub);
      document.getElementById('subtotal-food').textContent = formatRp(foodSub);
      document.getElementById('cart-total').textContent = formatRp(rentalSub + foodSub);
      refreshIcons();
    }

    function openCart() {
      document.getElementById('cart-drawer').classList.remove('hidden');
      const d = document.getElementById('booking-date');
      if (d && !d.value) {
        d.value = new Date().toISOString().split('T')[0];
      }
      toggleBookingFields();
      refreshIcons();
    }

    function closeCart() {
      document.getElementById('cart-drawer').classList.add('hidden');
    }

    function toggleBookingFields() {
      const orderType = document.getElementById('order-type').value;
      const fields = document.getElementById('booking-time-fields');
      if (orderType === 'Takeaway') fields.classList.add('hidden');
      else fields.classList.remove('hidden');
    }

    function handleCheckout(e) {
      e.preventDefault();
      if (cart.length === 0) return;

      const customerName = document.getElementById('cust-name').value.trim();
      const customerPhone = document.getElementById('cust-phone').value.trim();
      const orderType = document.getElementById('order-type').value;
      const paymentMethod = document.getElementById('payment-method').value;
      const bookingDate = document.getElementById('booking-date').value || '-';
      const bookingTime = document.getElementById('booking-time').value || '-';
      const note = document.getElementById('order-note').value.trim();

      const total = cart.reduce((s, i) => s + (i.price * i.qty), 0);
      const code = 'GH-' + String(Date.now()).slice(-6);

      const newOrder = {
        id: code,
        createdAt: new Date().toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }),
        customerName,
        customerPhone,
        orderType,
        paymentMethod,
        bookingDate: orderType === 'Takeaway' ? '-' : bookingDate,
        bookingTime: orderType === 'Takeaway' ? '-' : bookingTime,
        note,
        status: 'Menunggu',
        total,
        items: structuredClone(cart)
      };

      db.orders.unshift(newOrder);
      saveDB();

      cart = [];
      document.getElementById('checkout-form').reset();
      updateCartUI();
      renderMenuGrid();
      closeCart();
      openReceipt(newOrder);
      showToast('Pesanan berhasil disimpan ke database!');
    }

    function openReceipt(order) {
      document.getElementById('receipt-code').textContent = `${order.id} · ${order.createdAt}`;
      document.getElementById('receipt-body').innerHTML = `
        <div class="space-y-1.5 text-slate-700 border-b border-dashed border-slate-300 pb-3">
          <div class="flex justify-between"><span>Nama</span><strong class="text-slate-900">${escapeHtml(order.customerName)}</strong></div>
          <div class="flex justify-between"><span>WhatsApp</span><span>${escapeHtml(order.customerPhone)}</span></div>
          <div class="flex justify-between"><span>Tipe</span><span>${escapeHtml(order.orderType)}</span></div>
          ${order.bookingDate !== '-' ? `<div class="flex justify-between"><span>Jadwal</span><span>${escapeHtml(order.bookingDate)} ${escapeHtml(order.bookingTime)}</span></div>` : ''}
          <div class="flex justify-between"><span>Pembayaran</span><span>${escapeHtml(order.paymentMethod)}</span></div>
          <div class="flex justify-between"><span>Status</span><span class="font-bold text-amber-700">${escapeHtml(order.status)}</span></div>
        </div>
        <div class="space-y-2 border-b border-dashed border-slate-300 pb-3">
          ${order.items.map(i => `
            <div class="flex justify-between gap-2">
              <div>
                <div class="font-semibold text-slate-900">${escapeHtml(i.title)}</div>
                <div class="text-xs text-slate-500">${i.qty} x ${formatRp(i.price)}</div>
              </div>
              <div class="font-bold text-slate-900 whitespace-nowrap">${formatRp(i.price * i.qty)}</div>
            </div>
          `).join('')}
        </div>
        ${order.note ? `<div class="text-xs bg-slate-50 rounded-xl p-3 text-slate-600"><strong>Catatan:</strong> ${escapeHtml(order.note)}</div>` : ''}
        <div class="flex justify-between text-base font-extrabold text-slate-900">
          <span>Total</span>
          <span class="text-blue-700">${formatRp(order.total)}</span>
        </div>
      `;
      document.getElementById('receipt-modal').classList.remove('hidden');
      refreshIcons();
    }

    function closeReceipt() {
      document.getElementById('receipt-modal').classList.add('hidden');
    }

    // =========================================================================
    // ADMIN / DATABASE VIEW
    // =========================================================================
    function renderAdmin() {
      const revenue = db.orders
        .filter(o => o.status !== 'Dibatalkan')
        .reduce((s, o) => s + Number(o.total || 0), 0);

      document.getElementById('admin-kpi').innerHTML = `
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
          <div class="text-xs font-semibold text-slate-500">Total Transaksi</div>
          <div class="text-2xl font-extrabold text-slate-900 mt-1">${db.orders.length}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
          <div class="text-xs font-semibold text-slate-500">Total Pendapatan</div>
          <div class="text-xl sm:text-2xl font-extrabold text-emerald-700 mt-1">${formatRp(revenue)}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
          <div class="text-xs font-semibold text-slate-500">Menu Aktif</div>
          <div class="text-2xl font-extrabold text-blue-700 mt-1">${db.menu.length}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
          <div class="text-xs font-semibold text-slate-500">Zona Konsol</div>
          <div class="text-2xl font-extrabold text-amber-600 mt-1">${db.consoles.length}</div>
        </div>
      `;

      switchAdminTab(activeAdminTab);
    }

    function switchAdminTab(tab) {
      activeAdminTab = tab;
      ['orders', 'menu', 'sql'].forEach(t => {
        document.getElementById(`admin-panel-${t}`).classList.toggle('hidden', t !== tab);
        const btn = document.getElementById(`tab-${t}`);
        if (t === tab) {
          btn.className = 'px-4 py-3 text-sm font-bold border-b-2 border-blue-700 text-blue-700 whitespace-nowrap';
        } else {
          btn.className = 'px-4 py-3 text-sm font-semibold border-b-2 border-transparent text-slate-600 hover:text-slate-900 whitespace-nowrap';
        }
      });

      if (tab === 'orders') renderOrdersTable();
      if (tab === 'menu') renderAdminMenuTable();
      if (tab === 'sql') renderSQLPreview();
      refreshIcons();
    }

    function renderOrdersTable() {
      const statuses = ['Semua', 'Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'];
      document.getElementById('order-status-filters').innerHTML = statuses.map(st => `
        <button type="button" onclick="activeOrderFilter='${st}'; renderOrdersTable();" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap ${
          activeOrderFilter === st ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'
        }">${st}</button>
      `).join('');

      const rows = activeOrderFilter === 'Semua'
        ? db.orders
        : db.orders.filter(o => o.status === activeOrderFilter);

      const tbody = document.getElementById('orders-tbody');
      const empty = document.getElementById('orders-empty');

      if (rows.length === 0) {
        tbody.innerHTML = '';
        empty.classList.remove('hidden');
        refreshIcons();
        return;
      }
      empty.classList.add('hidden');

      tbody.innerHTML = rows.map(o => `
        <tr class="hover:bg-slate-50/70">
          <td class="px-4 py-3 align-top">
            <div class="font-mono font-bold text-slate-900 text-xs">${escapeHtml(o.id)}</div>
            <div class="text-[11px] text-slate-500">${escapeHtml(o.createdAt)}</div>
          </td>
          <td class="px-4 py-3 align-top">
            <div class="font-semibold text-slate-900">${escapeHtml(o.customerName)}</div>
            <div class="text-xs text-slate-500">${escapeHtml(o.customerPhone)}</div>
          </td>
          <td class="px-4 py-3 align-top text-xs">
            <div class="font-semibold text-slate-700">${escapeHtml(o.orderType)}</div>
            <div class="text-slate-500">${o.bookingDate !== '-' ? `${escapeHtml(o.bookingDate)} ${escapeHtml(o.bookingTime)}` : 'Langsung'}</div>
          </td>
          <td class="px-4 py-3 align-top text-xs text-slate-700 max-w-xs">
            ${o.items.map(i => `<div>${i.qty}x ${escapeHtml(i.title)}</div>`).join('')}
          </td>
          <td class="px-4 py-3 align-top font-bold text-slate-900 whitespace-nowrap">${formatRp(o.total)}</td>
          <td class="px-4 py-3 align-top">
            <select onchange="updateOrderStatus('${o.id}', this.value)" class="text-xs font-semibold rounded-lg border border-slate-200 px-2 py-1 bg-white outline-none">
              ${['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'].map(s => `<option value="${s}" ${o.status === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </td>
          <td class="px-4 py-3 align-top text-right whitespace-nowrap space-x-1">
            <button type="button" onclick="viewOrderReceipt('${o.id}')" title="Lihat Struk" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 hover:bg-blue-100 text-slate-700 hover:text-blue-700">
              <i data-lucide="receipt" class="w-4 h-4"></i>
            </button>
            <button type="button" onclick="deleteOrder('${o.id}')" title="Hapus" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 hover:bg-rose-100 text-slate-700 hover:text-rose-700">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
          </td>
        </tr>
      `).join('');
      refreshIcons();
    }

    function updateOrderStatus(id, newStatus) {
      const o = db.orders.find(x => x.id === id);
      if (!o) return;
      o.status = newStatus;
      saveDB();
      renderAdmin();
      showToast(`Status ${id} diubah ke ${newStatus}`, 'info');
    }

    function viewOrderReceipt(id) {
      const o = db.orders.find(x => x.id === id);
      if (o) openReceipt(o);
    }

    function deleteOrder(id) {
      db.orders = db.orders.filter(x => x.id !== id);
      saveDB();
      renderAdmin();
      showToast(`Pesanan ${id} dihapus`, 'info');
    }

    function renderAdminMenuTable() {
      document.getElementById('admin-menu-tbody').innerHTML = db.menu.map(m => `
        <tr class="hover:bg-slate-50/70">
          <td class="px-4 py-3 font-mono text-xs text-slate-500">#${m.id}</td>
          <td class="px-4 py-3 font-semibold text-slate-900">${escapeHtml(m.name)}</td>
          <td class="px-4 py-3 text-xs text-slate-600">${escapeHtml(m.category)}</td>
          <td class="px-4 py-3 font-bold text-slate-900">${formatRp(m.price)}</td>
          <td class="px-4 py-3 text-right">
            <button type="button" onclick="deleteMenu(${m.id})" class="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg">
              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
              <span>Hapus</span>
            </button>
          </td>
        </tr>
      `).join('');
      refreshIcons();
    }

    function handleAddMenu(e) {
      e.preventDefault();
      const name = document.getElementById('new-menu-name').value.trim();
      const category = document.getElementById('new-menu-cat').value;
      const price = Number(document.getElementById('new-menu-price').value || 0);
      if (!name || price <= 0) return;

      db.menu.push({ id: db.nextMenuId++, name, category, price, desc: '', favorite: false });
      saveDB();
      document.getElementById('add-menu-form').reset();
      renderAdmin();
      renderMenuGrid();
      showToast(`Menu "${name}" ditambahkan ke database`);
    }

    function deleteMenu(id) {
      db.menu = db.menu.filter(m => m.id !== id);
      cart = cart.filter(c => !(c.type === 'food' && c.refId === String(id)));
      saveDB();
      updateCartUI();
      renderAdmin();
      renderMenuGrid();
      showToast('Menu dihapus dari database', 'info');
    }

    // =========================================================================
    // SQL & JSON EXPORT
    // =========================================================================
    function sqlEsc(val) {
      return String(val || '').replace(/'/g, "''");
    }

    function generateSQL() {
      let lines = [
        '-- Database MySQL: Gamehunt Station Majalengka',
        '-- Dibuat otomatis dari aplikasi Web Wisata & Pemesanan',
        '',
        'CREATE DATABASE IF NOT EXISTS gamehunt_station;',
        'USE gamehunt_station;',
        '',
        'CREATE TABLE IF NOT EXISTS paket_konsol (',
        '  id VARCHAR(40) PRIMARY KEY,',
        '  nama_konsol VARCHAR(80) NOT NULL,',
        '  tier VARCHAR(40) NOT NULL,',
        '  layar VARCHAR(80) NOT NULL,',
        '  durasi_jam INT NOT NULL,',
        '  harga INT NOT NULL,',
        '  bonus VARCHAR(80) DEFAULT NULL',
        ');',
        '',
        'CREATE TABLE IF NOT EXISTS menu_items (',
        '  id INT AUTO_INCREMENT PRIMARY KEY,',
        '  nama_menu VARCHAR(120) NOT NULL,',
        '  kategori VARCHAR(40) NOT NULL,',
        '  harga INT NOT NULL,',
        '  is_favorit TINYINT(1) DEFAULT 0',
        ');',
        '',
        'CREATE TABLE IF NOT EXISTS pesanan (',
        '  id VARCHAR(20) PRIMARY KEY,',
        '  nama_pelanggan VARCHAR(100) NOT NULL,',
        '  no_whatsapp VARCHAR(30) NOT NULL,',
        '  tipe_pesanan VARCHAR(40) NOT NULL,',
        '  tanggal_booking VARCHAR(20),',
        '  jam_booking VARCHAR(10),',
        '  metode_bayar VARCHAR(40) NOT NULL,',
        '  status VARCHAR(30) DEFAULT \'Menunggu\',',
        '  total INT NOT NULL,',
        '  catatan TEXT',
        ');',
        '',
        'CREATE TABLE IF NOT EXISTS detail_pesanan (',
        '  id INT AUTO_INCREMENT PRIMARY KEY,',
        '  pesanan_id VARCHAR(20) NOT NULL,',
        '  jenis VARCHAR(20) NOT NULL,',
        '  nama_item VARCHAR(150) NOT NULL,',
        '  qty INT NOT NULL,',
        '  harga_satuan INT NOT NULL,',
        '  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE',
        ');',
        '',
        '-- Data Paket Rental Konsol'
      ];

      db.consoles.forEach(c => {
        c.packages.forEach(p => {
          lines.push(`INSERT INTO paket_konsol (id, nama_konsol, tier, layar, durasi_jam, harga, bonus) VALUES ('${sqlEsc(c.id)}-${p.hours}h', '${sqlEsc(c.name)}', '${sqlEsc(c.tier)}', '${sqlEsc(c.display)}', ${p.hours}, ${p.price}, ${p.bonus ? `'${sqlEsc(p.bonus)}'` : 'NULL'});`);
        });
      });

      lines.push('', '-- Data Menu Rice N Noodle');
      db.menu.forEach(m => {
        lines.push(`INSERT INTO menu_items (id, nama_menu, kategori, harga, is_favorit) VALUES (${m.id}, '${sqlEsc(m.name)}', '${sqlEsc(m.category)}', ${m.price}, ${m.favorite ? 1 : 0});`);
      });

      if (db.orders.length > 0) {
        lines.push('', '-- Data Pesanan Tersimpan');
        db.orders.forEach(o => {
          lines.push(`INSERT INTO pesanan (id, nama_pelanggan, no_whatsapp, tipe_pesanan, tanggal_booking, jam_booking, metode_bayar, status, total, catatan) VALUES ('${sqlEsc(o.id)}', '${sqlEsc(o.customerName)}', '${sqlEsc(o.customerPhone)}', '${sqlEsc(o.orderType)}', '${sqlEsc(o.bookingDate)}', '${sqlEsc(o.bookingTime)}', '${sqlEsc(o.paymentMethod)}', '${sqlEsc(o.status)}', ${o.total}, '${sqlEsc(o.note)}');`);
          o.items.forEach(i => {
            lines.push(`INSERT INTO detail_pesanan (pesanan_id, jenis, nama_item, qty, harga_satuan) VALUES ('${sqlEsc(o.id)}', '${sqlEsc(i.type)}', '${sqlEsc(i.title)}', ${i.qty}, ${i.price});`);
          });
        });
      }

      return lines.join('\n');
    }

    function renderSQLPreview() {
      document.getElementById('sql-preview').textContent = generateSQL();
    }

    function copySQL() {
      const text = generateSQL();
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
          showToast('Skema SQL disalin ke clipboard');
        }).catch(() => fallbackCopy(text));
      } else {
        fallbackCopy(text);
      }
    }

    function fallbackCopy(text) {
      const ta = document.createElement('textarea');
      ta.value = text;
      document.body.appendChild(ta);
      ta.select();
      try {
        document.execCommand('copy');
        showToast('Skema SQL disalin ke clipboard');
      } catch (e) {
        showToast('Gagal menyalin otomatis', 'error');
      }
      ta.remove();
    }

    function triggerDownload(filename, content, mime) {
      const blob = new Blob([content], { type: mime });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = filename;
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    }

    function downloadSQL() {
      triggerDownload('gamehunt_db.sql', generateSQL(), 'application/sql');
      showToast('File gamehunt_db.sql diunduh');
    }

    function downloadJSON() {
      triggerDownload('gamehunt_db.json', JSON.stringify(db, null, 2), 'application/json');
      showToast('File gamehunt_db.json diunduh');
    }

    function openConfirmReset() {
      document.getElementById('reset-modal').classList.remove('hidden');
    }

    function closeConfirmReset() {
      document.getElementById('reset-modal').classList.add('hidden');
    }

    function confirmResetDatabase() {
      db = {
        consoles: structuredClone(DEFAULT_CONSOLES),
        menu: structuredClone(DEFAULT_MENU),
        orders: [],
        nextMenuId: 37
      };
      cart = [];
      saveDB();
      closeConfirmReset();
      updateCartUI();
      renderConsoleGrid();
      renderMenuGrid();
      renderAdmin();
      showToast('Database dikembalikan ke data awal');
    }

    // =========================================================================
    // LIGHTBOX FOTO TESTIMONI
    // =========================================================================
    function openLightbox(src, caption) {
      document.getElementById('lightbox-img').src = src;
      document.getElementById('lightbox-caption').textContent = caption || '';
      document.getElementById('lightbox-modal').classList.remove('hidden');
      refreshIcons();
    }

    function closeLightbox() {
      document.getElementById('lightbox-modal').classList.add('hidden');
    }

    // INIT
    document.addEventListener('DOMContentLoaded', () => {
      loadDB();
      renderConsoleFilters();
      renderConsoleGrid();
      renderMenuFilters();
      renderMenuGrid();
      updateCartUI();
      updateAuthUI();
      refreshIcons();
    });

    // =========================================================================
    // LIVE MYSQL BACKEND + SESSION AUTH (api.php -> MySQL gamehunt_station)
    // =========================================================================
    async function apiRequest(action, payload = null) {
      const opts = payload
        ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }
        : { method: 'GET' };
      const res = await fetch(`api.php?action=${encodeURIComponent(action)}`, opts);
      const data = await res.json();
      if (!data.ok) throw new Error(data.error || 'Terjadi kesalahan server MySQL');
      return data;
    }

    async function syncFromMySQL(silent = false) {
      try {
        const data = await apiRequest('bootstrap');
        if (data.user) currentUser = data.user;
        db.consoles = data.consoles;
        db.menu = data.menu;
        db.orders = data.orders || [];
        db.consoles.forEach(c => {
          if (selectedDuration[c.id] === undefined) selectedDuration[c.id] = 0;
        });
        updateAuthUI();
        renderConsoleFilters();
        renderConsoleGrid();
        renderMenuFilters();
        renderMenuGrid();
        updateCartUI();
        if (!document.getElementById('view-admin').classList.contains('hidden')) {
          if (isAdmin()) renderAdmin();
          else switchView('wisata');
        }
        if (!silent) showToast('Data berhasil disinkronkan dari MySQL');
      } catch (err) {
        console.warn('MySQL API belum aktif:', err.message);
        if (!silent) showToast('Gagal konek MySQL: ' + err.message, 'error');
      }
    }

    handleAdminLogin = async function(e) {
      e.preventDefault();
      const username = document.getElementById('login-username').value.trim();
      const password = document.getElementById('login-password').value;
      const errEl = document.getElementById('login-error');
      try {
        const res = await apiRequest('login', { username, password });
        currentUser = res.user;
        errEl.classList.add('hidden');
        closeLoginModal();
        await syncFromMySQL(true);
        switchView('admin');
        showToast('Login berhasil sebagai Admin!');
      } catch (err) {
        errEl.textContent = err.message || 'Login admin gagal.';
        errEl.classList.remove('hidden');
      }
    };

    continueAsGuest = async function() {
      try {
        const res = await apiRequest('login_guest', {});
        currentUser = res.user;
      } catch (err) {
        currentUser = { username: 'guest', name: 'Pengunjung (Guest)', role: 'guest' };
      }
      db.orders = [];
      updateAuthUI();
      closeLoginModal();
      switchView('wisata');
      showToast('Masuk sebagai Guest (Pelanggan)', 'info');
    };

    doLogout = async function() {
      try {
        await apiRequest('logout', {});
      } catch (err) {}
      currentUser = { username: 'guest', name: 'Pengunjung (Guest)', role: 'guest' };
      db.orders = [];
      updateAuthUI();
      switchView('wisata');
      showToast('Berhasil logout. Kembali ke mode Guest.', 'info');
    };

    handleCheckout = async function(e) {
      e.preventDefault();
      if (cart.length === 0) return;

      const customerName = document.getElementById('cust-name').value.trim();
      const customerPhone = document.getElementById('cust-phone').value.trim();
      const orderType = document.getElementById('order-type').value;
      const paymentMethod = document.getElementById('payment-method').value;
      const bookingDate = document.getElementById('booking-date').value || '-';
      const bookingTime = document.getElementById('booking-time').value || '-';
      const note = document.getElementById('order-note').value.trim();

      const payload = {
        customerName,
        customerPhone,
        orderType,
        paymentMethod,
        bookingDate: orderType === 'Takeaway' ? '-' : bookingDate,
        bookingTime: orderType === 'Takeaway' ? '-' : bookingTime,
        note,
        items: structuredClone(cart)
      };

      try {
        const result = await apiRequest('create_order', payload);
        const newOrder = {
          id: result.id,
          createdAt: new Date().toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }),
          customerName,
          customerPhone,
          orderType,
          paymentMethod,
          bookingDate: payload.bookingDate,
          bookingTime: payload.bookingTime,
          note,
          status: 'Menunggu',
          total: result.total,
          items: payload.items
        };
        cart = [];
        document.getElementById('checkout-form').reset();
        updateCartUI();
        closeCart();
        openReceipt(newOrder);
        if (isAdmin()) await syncFromMySQL(true);
        showToast('Pesanan berhasil disimpan ke MySQL!');
      } catch (err) {
        showToast('Gagal simpan ke MySQL: ' + err.message, 'error');
      }
    };

    updateOrderStatus = async function(id, newStatus) {
      try {
        await apiRequest('update_order_status', { id, status: newStatus });
        await syncFromMySQL(true);
        showToast(`Status ${id} diubah ke ${newStatus}`, 'info');
      } catch (err) {
        showToast('Gagal ubah status: ' + err.message, 'error');
      }
    };

    deleteOrder = async function(id) {
      try {
        await apiRequest('delete_order', { id });
        await syncFromMySQL(true);
        showToast(`Pesanan ${id} dihapus dari MySQL`, 'info');
      } catch (err) {
        showToast('Gagal hapus pesanan: ' + err.message, 'error');
      }
    };

    handleAddMenu = async function(e) {
      e.preventDefault();
      const name = document.getElementById('new-menu-name').value.trim();
      const category = document.getElementById('new-menu-cat').value;
      const price = Number(document.getElementById('new-menu-price').value || 0);
      if (!name || price <= 0) return;

      try {
        await apiRequest('add_menu', { name, category, price, desc: '', favorite: false });
        document.getElementById('add-menu-form').reset();
        await syncFromMySQL(true);
        showToast(`Menu "${name}" disimpan ke MySQL`);
      } catch (err) {
        showToast('Gagal tambah menu: ' + err.message, 'error');
      }
    };

    deleteMenu = async function(id) {
      try {
        await apiRequest('delete_menu', { id });
        cart = cart.filter(c => !(c.type === 'food' && c.refId === String(id)));
        await syncFromMySQL(true);
        showToast('Menu dihapus dari MySQL', 'info');
      } catch (err) {
        showToast('Gagal hapus menu: ' + err.message, 'error');
      }
    };

    document.addEventListener('DOMContentLoaded', () => {
      syncFromMySQL(true);
    });
  </script>
</body>
</html>
