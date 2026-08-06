<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Katalog UMKM Desa Rejomulyo</title>
  <meta name="description"
    content="Temukan produk-produk unggulan UMKM Desa Rejomulyo. Pesan langsung via WhatsApp dengan mudah dan cepat." />
  <meta name="keywords" content="UMKM Rejomulyo, produk desa, kuliner, kerajinan, Rejomulyo" />

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap"
    rel="stylesheet" />

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            heading: ['Montserrat', 'sans-serif'],
          },
          colors: {
            primary: {
              50: '#fef9ec', 100: '#fdf0c8', 200: '#fae08d',
              300: '#f7cc52', 400: '#f4b92a', 500: '#e8a012',
              600: '#cc7d0c', 700: '#a85c0e', 800: '#894812', 900: '#713b13',
            },
            wa: { DEFAULT: '#25D366', dark: '#128C7E' },
          },
          boxShadow: {
            card: '0 2px 16px 0 rgba(0,0,0,0.07)',
            'card-hover': '0 8px 32px 0 rgba(0,0,0,0.13)',
          },
          animation: {
            'fade-in': 'fadeIn .35s ease both',
            'slide-up': 'slideUp .4s cubic-bezier(.22,1,.36,1) both',
            'modal-in': 'modalIn .3s cubic-bezier(.22,1,.36,1) both',
          },
          keyframes: {
            fadeIn: { from: { opacity: 0 }, to: { opacity: 1 } },
            slideUp: { from: { opacity: 0, transform: 'translateY(24px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
            modalIn: { from: { opacity: 0, transform: 'scale(0.95) translateY(16px)' }, to: { opacity: 1, transform: 'scale(1) translateY(0)' } },
          },
        },
      },
    };
  </script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css" />
</head>

<body class="bg-[#f8f7f4] font-sans text-gray-800 min-h-screen">

  <!-- ========== HEADER ========== -->
  <header id="site-header" class="sticky top-0 z-50 bg-white/90 backdrop-blur-md shadow-sm border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">

      <!-- Logo -->
      <div class="flex items-center gap-3">
        <!-- Logo di Header -->
        <div class="flex items-center gap-3">
          <img src="assets/products/logo1.jpg" alt="Logo Desa Rejomulyo"
            class="w-9 h-9 object-contain rounded-xl shadow-sm border border-gray-100 bg-white" />

          <div class="leading-tight">
            <p class="font-heading font-extrabold text-sm text-gray-900 uppercase tracking-wider">UMKM</p>
            <p class="text-[10px] text-primary-600 font-semibold uppercase tracking-widest -mt-0.5">Desa Rejomulyo</p>
          </div>
        </div>

      </div>

      <!-- Nav desktop -->
      <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
        <a href="#katalog" class="hover:text-primary-600 transition-colors">Katalog</a>
        <a href="#tentang" class="hover:text-primary-600 transition-colors">Tentang</a>
        <a href="#lokasi" class="hover:text-primary-600 transition-colors">Lokasi</a>
      </nav>

      <!-- Right actions -->
      <div class="flex items-center gap-2">
        <!-- Admin indicator (hidden by default) -->
        <span id="admin-badge"
          class="hidden items-center gap-1.5 bg-primary-100 text-primary-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-primary-200">
          <span class="w-1.5 h-1.5 bg-primary-500 rounded-full animate-pulse"></span>
          Admin
        </span>

        <!-- Keranjang Belanja -->
        <button id="btn-keranjang" onclick="bukaModalKeranjang()"
          class="relative inline-flex items-center justify-center w-10 h-10 bg-gray-100 hover:bg-primary-100 text-gray-700 hover:text-primary-700 rounded-xl transition-all duration-200"
          aria-label="Keranjang Belanja">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          <!-- Badge jumlah item -->
          <span id="cart-badge"
            class="cart-badge hidden absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center leading-none">
            0
          </span>
        </button>

        <!-- Login/Logout button -->
        <button id="btn-auth"
          class="inline-flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold px-3 py-2 rounded-xl shadow transition-all duration-200"
          onclick="toggleAuth()">
          <svg id="auth-icon-lock" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
          <span id="auth-label">Login Admin</span>
        </button>

        <!-- Lihat Produk CTA -->
        <a href="#katalog"
          class="hidden sm:inline-flex items-center gap-2 bg-primary-500 hover:bg-primary-600 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow transition-all duration-200 hover:shadow-md">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
          Lihat Produk
        </a>
      </div>
    </div>
  </header>

  <!-- ========== HERO ========== -->
  <section class="relative overflow-hidden bg-gradient-to-br from-primary-50 via-white to-amber-50 pt-16 pb-20">
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-primary-200/40 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-16 -left-16 w-72 h-72 bg-amber-100/60 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <span
        class="inline-flex items-center gap-1.5 bg-primary-100 text-primary-700 text-xs font-semibold px-3 py-1 rounded-full mb-5 uppercase tracking-widest">
        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full animate-pulse"></span>
        Desa Rejomulyo
      </span>

      <h1 class="font-heading font-black text-4xl sm:text-5xl lg:text-6xl text-gray-900 leading-tight mb-4">
        Katalog Produk<br />
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-amber-500">UMKM Unggulan</span>
      </h1>
      <p class="text-gray-500 text-base sm:text-lg max-w-xl mx-auto mb-8">
        Temukan produk-produk berkualitas dari warga Desa Rejomulyo. Pesan langsung via WhatsApp, mudah &amp; cepat.
      </p>

      <!-- Stats -->
      <div
        class="inline-flex items-center gap-8 bg-white/80 backdrop-blur rounded-2xl shadow-card px-8 py-4 border border-gray-100">
        <div class="text-center">
          <p id="stat-total" class="font-heading font-black text-2xl text-primary-500">–</p>
          <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mt-0.5">Produk</p>
        </div>
        <div class="w-px h-8 bg-gray-200"></div>
        <div class="text-center">
          <p id="stat-kategori" class="font-heading font-black text-2xl text-primary-500">–</p>
          <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mt-0.5">Kategori</p>
        </div>
        <div class="w-px h-8 bg-gray-200"></div>
        <div class="text-center">
          <p class="font-heading font-black text-2xl text-wa">WA</p>
          <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mt-0.5">Order Mudah</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== FILTER BAR ========== -->
  <section class="sticky top-16 z-40 bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap gap-3 items-center">
      <span class="text-xs font-semibold text-gray-500 uppercase tracking-widest mr-1">Filter:</span>

      <!-- Kategori -->
      <div class="relative">
        <select id="filter-kategori"
          class="appearance-none bg-gray-50 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl px-4 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-primary-400 cursor-pointer transition">
          <option value="">Semua Kategori</option>
        </select>
        <svg class="w-4 h-4 text-gray-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none"
          viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </div>

      <!-- Sort -->
      <div class="relative">
        <select id="filter-sort"
          class="appearance-none bg-gray-50 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl px-4 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-primary-400 cursor-pointer transition">
          <option value="default">Urutan Default</option>
          <option value="harga-asc">Harga Terendah</option>
          <option value="harga-desc">Harga Tertinggi</option>
          <option value="nama">Nama A–Z</option>
        </select>
        <svg class="w-4 h-4 text-gray-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none"
          viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </div>

      <!-- Search -->
      <div class="relative flex-1 max-w-xs ml-auto">
        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none"
          viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z" />
        </svg>
        <input id="filter-search" type="text" placeholder="Cari produk..."
          class="w-full bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-xl pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-400 transition" />
      </div>

      <!-- Result count -->
      <p id="result-count" class="text-xs text-gray-400 font-medium whitespace-nowrap"></p>
    </div>
  </section>

  <!-- ========== KATALOG ========== -->
  <main id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Admin toolbar (hanya muncul saat login admin) -->
    <div id="admin-toolbar"
      class="hidden mb-6 flex items-center justify-between bg-primary-50 border border-primary-200 rounded-2xl px-5 py-3.5">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 bg-primary-500 rounded-lg flex items-center justify-center">
          <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>
        <div>
          <p class="text-sm font-bold text-primary-800">Mode Admin Aktif</p>
          <p class="text-xs text-primary-600">Anda dapat menambah, mengedit, dan menghapus produk.</p>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <!-- Tombol Kelola Kategori -->
        <button id="btn-kelola-kategori" onclick="bukaModalKategori()"
          class="inline-flex items-center gap-2 bg-white hover:bg-primary-50 border border-primary-300 text-primary-700 text-sm font-semibold px-3 py-2.5 rounded-xl transition-all duration-200">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
          </svg>
          Kelola Kategori
        </button>
        <button id="btn-tambah-produk-admin" onclick="bukaModalTambahAdmin()"
          class="inline-flex items-center gap-2 bg-primary-500 hover:bg-primary-600 text-white text-sm font-bold px-4 py-2.5 rounded-xl shadow transition-all duration-200 hover:-translate-y-0.5">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Produk
        </button>
      </div>
    </div>

    <!-- Tombol tambah produk (untuk user biasa) -->
    <div id="user-add-btn-wrap" class="mb-6 flex justify-end">
      <button onclick="bukaModalUserInfo()"
        class="inline-flex items-center gap-2 bg-white hover:bg-primary-50 border border-primary-200 text-primary-700 text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all duration-200">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Produk
      </button>
    </div>

    <!-- Skeleton loading -->
    <div id="skeleton-grid" class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 lg:gap-6">
      <!-- diisi JS -->
    </div>

    <!-- Product grid -->
    <div id="product-grid" class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 lg:gap-6 hidden">
      <!-- diisi JS -->
    </div>

    <!-- Empty state -->
    <div id="empty-state" class="hidden flex-col items-center justify-center py-24 text-center">
      <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
        <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <p class="text-gray-400 font-medium text-base">Produk tidak ditemukan</p>
      <p class="text-gray-300 text-sm mt-1">Coba kata kunci atau filter lain</p>
    </div>

    <!-- Pagination -->
    <div id="pagination-container" class="hidden mt-8 flex items-center justify-center gap-2">
      <!-- diisi JS -->
    </div>

  </main>

  <!-- ========== TENTANG ========== -->
  <section id="tentang" class="bg-white border-t border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
      <div>
        <span
          class="inline-block bg-primary-100 text-primary-700 text-xs font-semibold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">Tentang
          Kami</span>
        <h2 class="font-heading font-black text-3xl sm:text-4xl text-gray-900 leading-tight mb-4">
          Bangga Produk<br /><span class="text-primary-500">Desa Rejomulyo</span>
        </h2>
        <p class="text-gray-500 text-sm sm:text-base leading-relaxed mb-5">
          Katalog ini merupakan wadah bagi para pelaku UMKM di Desa Rejomulyo untuk mempromosikan produk-produk
          unggulannya secara digital. Kami hadir untuk memudahkan masyarakat menemukan dan memesan produk lokal
          berkualitas langsung dari produsennya.
        </p>
        <div class="flex items-center gap-2 text-wa font-semibold text-sm">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path
              d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
          </svg>
          Pesan mudah via WhatsApp
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div class="bg-primary-50 rounded-2xl p-5 text-center">
          <div class="w-10 h-10 bg-primary-500 rounded-xl flex items-center justify-center mx-auto mb-3">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <p class="font-heading font-bold text-gray-800 text-sm">Produk Asli</p>
          <p class="text-gray-500 text-xs mt-1">Langsung dari produsen lokal</p>
        </div>
        <div class="bg-amber-50 rounded-2xl p-5 text-center">
          <div class="w-10 h-10 bg-amber-400 rounded-xl flex items-center justify-center mx-auto mb-3">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <p class="font-heading font-bold text-gray-800 text-sm">Order Cepat</p>
          <p class="text-gray-500 text-xs mt-1">Langsung via WhatsApp</p>
        </div>
        <div class="bg-green-50 rounded-2xl p-5 text-center">
          <div class="w-10 h-10 bg-wa rounded-xl flex items-center justify-center mx-auto mb-3">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <p class="font-heading font-bold text-gray-800 text-sm">UMKM Lokal</p>
          <p class="text-gray-500 text-xs mt-1">Dukung usaha warga desa</p>
        </div>
        <div class="bg-blue-50 rounded-2xl p-5 text-center">
          <div class="w-10 h-10 bg-blue-400 rounded-xl flex items-center justify-center mx-auto mb-3">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
          <p class="font-heading font-bold text-gray-800 text-sm">Harga Terjangkau</p>
          <p class="text-gray-500 text-xs mt-1">Langsung harga produsen</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== LOKASI ========== -->
  <section id="lokasi" class="bg-[#f8f7f4] border-t border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-10">
        <span
          class="inline-block bg-red-100 text-red-600 text-xs font-semibold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">📍
          Lokasi Kami</span>
        <h2 class="font-heading font-black text-3xl sm:text-4xl text-gray-900 leading-tight mb-3">
          Temukan Kami di<br /><span class="text-red-500">Desa Rejomulyo</span>
        </h2>
        <p class="text-gray-500 text-sm max-w-md mx-auto">
          Kunjungi Desa Rejomulyo atau hubungi admin untuk informasi lebih lanjut mengenai produk dan pengiriman.
        </p>
      </div>

      <!-- Map container -->
      <div class="relative rounded-3xl overflow-hidden shadow-xl border border-gray-200 max-w-4xl mx-auto">
        <div class="map-click-overlay" onclick="bukaGoogleMaps()" title="Klik untuk buka di Google Maps"></div>
        <iframe id="google-map-frame"
          src="https://maps.google.com/maps?q=Rejomulyo,Kec.+Jati+Agung,+Lampung+Selatan&z=15&output=embed" width="100%"
          height="420" style="border:0; display:block;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade" title="Lokasi Desa Rejomulyo di Google Maps">
        </iframe>
        <!-- Overlay gradient bottom -->
        <div
          class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/20 to-transparent pointer-events-none">
        </div>
      </div>

      <!-- Tombol buka Google Maps --><!-- Logo -->
      <div class="flex justify-center mt-6">
        <button onclick="bukaGoogleMaps()"
          class="inline-flex items-center gap-3 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white font-bold text-base px-8 py-4 rounded-2xl shadow-lg shadow-red-200 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
          <span class="text-xl">📍</span>
          Menuju Lokasi?
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
          </svg>
        </button>
      </div>

      <!-- Koordinat info -->
      <p class="text-center text-xs text-gray-400 mt-3 font-mono">
        Desa Rejomulyo, Kec. Jati Agung, Kabupaten Lampung Selatan
      </p>
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
  <footer class="bg-gray-900 text-gray-400 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <div class="flex items-center justify-center gap-3 mb-4">
        <!-- Logo di Footer -->
        <div class="flex items-center justify-center gap-3 mb-4">
          <img src="assets/products/logo1.jpg" alt="Logo Desa Rejomulyo"
            class="w-8 h-8 object-contain rounded-xl shadow border border-gray-800 bg-white" />

          <div class="text-left">
            <p class="font-heading font-bold text-white text-sm uppercase tracking-wider">UMKM Desa Rejomulyo</p>
          </div>
        </div>
      </div>
      <p class="text-sm text-gray-500 mb-1">Katalog Produk Unggulan Warga Desa Rejomulyo</p>
      <p class="text-xs text-gray-600 mb-2">&copy; <span id="footer-year"></span> Katalog UMKM Desa Rejomulyo. All
        rights reserved.
      </p>
      <p class="text-xs text-gray-700 font-medium">Dikembangkan oleh <span class="text-primary-500 font-semibold">KKN
          Periode II Universitas Lampung 2026</span></p>
    </div>
  </footer>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Detail Produk (Baca + Pesan WA)
════════════════════════════════════════════════════════ -->
  <div id="modal-detail" class="modal-overlay hidden" role="dialog" aria-modal="true" aria-labelledby="detail-title">
    <div class="modal-box max-w-2xl max-h-[92vh] flex flex-col overflow-hidden">
      <!-- Header gambar -->
      <div class="relative h-56 sm:h-64 shrink-0 overflow-hidden bg-gray-100">
        <img id="detail-img" src="" alt="" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
        <button class="modal-close-btn" onclick="tutupModal('modal-detail')" aria-label="Tutup">
          <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
        <div class="absolute bottom-0 left-0 right-0 p-5">
          <span id="detail-kategori-badge"
            class="inline-block bg-primary-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full mb-2 uppercase tracking-wider"></span>
          <h2 id="detail-title" class="font-heading font-black text-white text-xl sm:text-2xl leading-tight"></h2>
          <p id="detail-harga" class="text-primary-300 font-bold text-lg mt-0.5"></p>
        </div>
      </div>

      <!-- Scrollable body -->
      <div class="overflow-y-auto flex-1 p-5 sm:p-6 space-y-5">
        <div>
          <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1.5">Deskripsi Produk</h3>
          <p id="detail-deskripsi" class="text-gray-600 text-sm leading-relaxed"></p>
        </div>
        <div class="bg-gray-50 rounded-2xl p-4">
          <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Info Penjual</h3>
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
              <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p id="detail-penjual" class="font-semibold text-gray-800 text-sm"></p>
              <p class="text-gray-500 text-xs mt-0.5 flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-red-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                    clip-rule="evenodd" />
                </svg>
                <span id="detail-lokasi-text"></span>
              </p>
              <!-- Tombol Google Maps per produk -->
              <a id="detail-maps-btn" href="#" target="_blank" rel="noopener noreferrer"
                class="hidden mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Lihat Lokasi di Google Maps
              </a>
            </div>
          </div>
        </div>
        <!-- Form WA -->
        <div class="border border-gray-100 rounded-2xl p-4 sm:p-5">
          <h3 class="font-semibold text-gray-800 text-base mb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-wa" viewBox="0 0 24 24" fill="currentColor">
              <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
            </svg>
            Pesan via WhatsApp
          </h3>
          <div class="space-y-3">
            <div>
              <label class="text-xs font-medium text-gray-500 block mb-1">Jumlah</label>
              <input id="wa-qty" type="number" min="1" value="1"
                class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-wa/40 focus:border-wa transition" />
            </div>
            <div>
              <label class="text-xs font-medium text-gray-500 block mb-1">Nama Anda</label>
              <input id="wa-name" type="text" placeholder="Contoh: Budi Santoso"
                class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-wa/40 focus:border-wa transition" />
            </div>
            <div>
              <label class="text-xs font-medium text-gray-500 block mb-1">Catatan (opsional)</label>
              <textarea id="wa-note" rows="2" placeholder="Misal: tanpa pedas, antar ke..."
                class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-wa/40 focus:border-wa transition resize-none"></textarea>
            </div>
          </div>
        </div>
      </div>

      <!-- Sticky CTA -->
      <div class="shrink-0 px-5 sm:px-6 py-4 bg-white border-t border-gray-100 flex gap-3">
        <button id="btn-tambah-keranjang-detail"
          class="flex-1 inline-flex items-center justify-center gap-2 bg-primary-100 hover:bg-primary-200 text-primary-700 font-bold text-sm rounded-2xl py-3 transition-all duration-200">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          Keranjang
        </button>
        <button id="wa-send-btn"
          class="flex-1 inline-flex items-center justify-center gap-2.5 bg-wa hover:bg-wa-dark text-white font-bold text-base rounded-2xl py-3.5 shadow-lg shadow-wa/30 transition-all duration-200 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path
              d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
          </svg>
          Pesan Sekarang
        </button>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Keranjang Belanja
════════════════════════════════════════════════════════ -->
  <div id="modal-keranjang" class="modal-overlay hidden" role="dialog" aria-modal="true"
    aria-labelledby="keranjang-title">
    <div class="modal-box max-w-lg w-full max-h-[92vh] flex flex-col">
      <!-- Header -->
      <div class="flex items-center justify-between mb-5 shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-primary-100 rounded-xl flex items-center justify-center">
            <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
          <div>
            <h2 id="keranjang-title" class="font-heading font-black text-xl text-gray-900">Keranjang Belanja</h2>
            <p id="keranjang-subtitle" class="text-xs text-gray-400">0 produk dipilih</p>
          </div>
        </div>
        <button class="modal-close-btn-sm" onclick="tutupModal('modal-keranjang')" aria-label="Tutup">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Daftar item keranjang -->
      <div id="keranjang-list" class="overflow-y-auto flex-1 space-y-3 pr-1">
        <!-- diisi JS -->
      </div>

      <!-- Empty keranjang -->
      <div id="keranjang-empty" class="hidden flex-col items-center justify-center py-12 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
          <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
        </div>
        <p class="text-gray-400 font-medium">Keranjang masih kosong</p>
        <p class="text-gray-300 text-sm mt-1">Tambahkan produk dari katalog</p>
        <button onclick="tutupModal('modal-keranjang')"
          class="mt-4 text-primary-600 text-sm font-semibold hover:underline">Lihat Katalog →</button>
      </div>

      <!-- Footer: total & checkout -->
      <div id="keranjang-footer" class="shrink-0 pt-4 border-t border-gray-100 mt-4 space-y-3">
        <!-- Nama pembeli -->
        <div>
          <label class="text-xs font-semibold text-gray-500 block mb-1">Nama Anda (untuk pesan WA)</label>
          <input id="keranjang-nama" type="text" placeholder="Contoh: Budi Santoso"
            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 transition" />
        </div>
        <!-- Total -->
        <div class="flex items-center justify-between bg-primary-50 rounded-xl px-4 py-3">
          <span class="text-sm font-semibold text-gray-700">Total Pesanan</span>
          <span id="keranjang-total" class="font-heading font-black text-lg text-primary-600">Rp 0</span>
        </div>
        <!-- Tombol hapus semua & checkout -->
        <div class="flex gap-2">
          <button onclick="kosongkanKeranjang()"
            class="flex-shrink-0 inline-flex items-center gap-1.5 bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold px-3 py-2.5 rounded-xl transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Kosongkan
          </button>
          <button id="btn-hapus-terpilih" onclick="hapusTerpilih()"
            class="hidden flex-shrink-0 inline-flex items-center gap-1.5 bg-orange-50 hover:bg-orange-100 text-orange-500 text-xs font-semibold px-3 py-2.5 rounded-xl transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Hapus Terpilih
          </button>
          <button id="btn-checkout-wa" onclick="checkoutViaWA()"
            class="flex-1 inline-flex items-center justify-center gap-2 bg-wa hover:bg-wa-dark text-white font-bold text-sm rounded-xl py-3 shadow-lg shadow-wa/25 transition-all hover:-translate-y-0.5">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
              <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
            </svg>
            Checkout via WhatsApp
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Admin Login
════════════════════════════════════════════════════════ -->
  <div id="modal-login" class="modal-overlay hidden" role="dialog" aria-modal="true" aria-labelledby="login-title">
    <div class="modal-box max-w-sm w-full">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h2 id="login-title" class="font-heading font-black text-xl text-gray-900">Login Admin</h2>
          <p class="text-xs text-gray-400 mt-0.5">Masukkan kredensial admin Anda</p>
        </div>
        <button class="modal-close-btn-sm" onclick="tutupModal('modal-login')" aria-label="Tutup">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <form id="form-login" onsubmit="submitLogin(event)" class="space-y-4">
        <div>
          <label class="text-xs font-semibold text-gray-600 block mb-1.5">Username</label>
          <input id="login-username" type="text" placeholder="admin" autocomplete="username"
            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 transition"
            required />
        </div>
        <div>
          <label class="text-xs font-semibold text-gray-600 block mb-1.5">Password</label>
          <div class="relative">
            <input id="login-password" type="password" placeholder="••••••••" autocomplete="current-password"
              class="w-full border border-gray-200 rounded-xl px-4 py-3 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 transition"
              required />
            <button type="button" onclick="togglePassword()"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
              <svg id="eye-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
          </div>
        </div>
        <p id="login-error" class="hidden text-xs text-red-500 font-medium bg-red-50 px-3 py-2 rounded-lg"></p>
        <button type="submit" id="btn-login-submit"
          class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
          <span id="login-btn-text">Masuk</span>
          <svg id="login-spinner" class="hidden animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
          </svg>
        </button>
      </form>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Tambah/Edit Produk (Admin)
════════════════════════════════════════════════════════ -->
  <div id="modal-produk-form" class="modal-overlay hidden" role="dialog" aria-modal="true"
    aria-labelledby="form-produk-title">
    <div class="modal-box max-w-lg w-full max-h-[92vh] flex flex-col">
      <div class="flex items-center justify-between mb-5 shrink-0">
        <h2 id="form-produk-title" class="font-heading font-black text-xl text-gray-900">Tambah Produk</h2>
        <button class="modal-close-btn-sm" onclick="tutupModal('modal-produk-form')" aria-label="Tutup">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <form id="form-produk" onsubmit="submitProdukForm(event)" enctype="multipart/form-data"
        class="overflow-y-auto flex-1 space-y-4 pr-1">
        <input type="hidden" id="form-produk-id" value="" />

        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <label class="form-label">Nama Produk *</label>
            <input id="fp-name" type="text" placeholder="Keripik Tempe Original" class="form-input" required />
          </div>
          <div>
            <label class="form-label">Kategori *</label>
            <select id="fp-category" class="form-input" required>
              <option value="">-- Pilih Kategori --</option>
            </select>
            <p class="text-xs text-gray-400 mt-1">Kategori bisa dikelola Admin melalui tombol "Kelola Kategori".</p>
          </div>
          <div>
            <label class="form-label">
              Harga (Rp) *
              <span class="text-gray-400 font-normal text-xs ml-1">&nbsp;</span>
            </label>
            <input id="fp-price" type="number" min="1" placeholder="Contoh: 15000" class="form-input" required />
          </div>
          <div class="col-span-2">
            <label class="form-label">Deskripsi</label>
            <textarea id="fp-description" rows="3" placeholder="Deskripsi singkat produk..."
              class="form-input resize-none"></textarea>
          </div>
          <div>
            <label class="form-label">Nama Penjual *</label>
            <input id="fp-seller" type="text" placeholder="Bu Sari – UMKM Tempe" class="form-input" required />
          </div>
          <div>
            <label class="form-label">Lokasi</label>
            <input id="fp-location" type="text" placeholder="RT 03/RW 01, Desa Rejomulyo" class="form-input" />
          </div>

          <!-- Upload Gambar -->
          <div class="col-span-2">
            <label class="form-label">Gambar Produk</label>
            <!-- Preview gambar -->
            <div id="img-preview-wrap" class="hidden mb-3 relative inline-block">
              <img id="img-preview" src="" alt="Preview"
                class="w-full h-40 object-cover rounded-xl border border-gray-200" />
              <button type="button" onclick="hapusGambar()"
                class="absolute top-1.5 right-1.5 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition">✕</button>
            </div>
            <!-- Input file -->
            <label for="fp-gambar" id="upload-label"
              class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-primary-50 hover:border-primary-400 transition-all duration-200">
              <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span class="text-sm text-gray-500 font-medium">Klik untuk upload gambar</span>
              <span class="text-xs text-gray-400 mt-1">JPG, PNG, WebP maks 5MB</span>
            </label>
            <input id="fp-gambar" name="gambar" type="file" accept="image/*" class="hidden" />
            <!-- Hidden field untuk menyimpan URL gambar yang ada -->
            <input type="hidden" id="fp-image" name="image_url" value="" />
            <!-- Hidden field flag hapus gambar -->
            <input type="hidden" id="fp-image-deleted" name="image_deleted" value="0" />
          </div>

          <!-- Google Maps URL -->
          <div class="col-span-2">
            <label class="form-label">Link Google Maps Lokasi Penjual <span
                class="text-gray-400 font-normal">(opsional)</span></label>
            <input id="fp-maps-url" type="url" placeholder="https://maps.google.com/..." class="form-input" />
            <p class="text-xs text-gray-400 mt-1">Tempel link Google Maps agar pembeli bisa langsung menemukan lokasi
              penjual.</p>
          </div>

          <!-- Nomor WhatsApp (tanpa validasi 62) -->
          <div class="col-span-2">
            <label class="form-label">Nomor WhatsApp Penjual *</label>
            <input id="fp-wa" type="text" placeholder="08123456789 atau 628123456789" class="form-input" required />
          </div>
        </div>

        <p id="form-produk-error" class="hidden text-xs text-red-500 bg-red-50 px-3 py-2 rounded-lg"></p>
      </form>

      <div class="shrink-0 pt-4 border-t border-gray-100 mt-4">
        <button type="submit" form="form-produk" id="btn-simpan-produk"
          class="w-full bg-primary-500 hover:bg-primary-600 text-white font-bold py-3 rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
          <span id="simpan-btn-text">Simpan Produk</span>
          <svg id="simpan-spinner" class="hidden animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Konfirmasi Hapus
════════════════════════════════════════════════════════ -->
  <div id="modal-hapus" class="modal-overlay hidden" role="dialog" aria-modal="true">
    <div class="modal-box max-w-sm w-full text-center">
      <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-7 h-7 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
      </div>
      <h2 class="font-heading font-black text-xl text-gray-900 mb-2">Hapus Produk?</h2>
      <p class="text-gray-500 text-sm mb-1">Apakah Anda yakin ingin menghapus:</p>
      <p id="hapus-nama-produk" class="font-semibold text-gray-800 text-base mb-6"></p>
      <div class="flex gap-3">
        <button onclick="tutupModal('modal-hapus')"
          class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl transition-all">
          Batal
        </button>
        <button id="btn-konfirmasi-hapus" onclick="konfirmasiHapus()"
          class="flex-1 bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition-all flex items-center justify-center gap-2">
          <span id="hapus-btn-text">Ya, Hapus</span>
          <svg id="hapus-spinner" class="hidden animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Info User (bukan admin)
════════════════════════════════════════════════════════ -->
  <div id="modal-user-info" class="modal-overlay hidden" role="dialog" aria-modal="true">
    <div class="modal-box max-w-sm w-full text-center">
      <button class="modal-close-btn-sm absolute top-4 right-4" onclick="tutupModal('modal-user-info')"
        aria-label="Tutup">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

      <div class="w-14 h-14 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-7 h-7 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <h2 class="font-heading font-black text-xl text-gray-900 mb-2">DISPLAY PRODUK KE ETALASE YUK!</h2>
      <p class="text-gray-500 text-sm mb-6">
        Untuk mendaftarkan produk UMKM Anda, silakan hubungi admin melalui WhatsApp atau email kami.
      </p>
      <a id="user-info-wa-btn" href="#" target="_blank" rel="noopener noreferrer"
        class="w-full inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-wa to-wa-dark text-white font-bold text-base py-3.5 rounded-2xl shadow-lg shadow-wa/25 transition-all hover:-translate-y-0.5 hover:shadow-xl">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
          <path
            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
        </svg>
        Hubungi Admin
      </a>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Manajemen Kategori (Admin)
════════════════════════════════════════════════════════ -->
  <div id="modal-kategori" class="modal-overlay hidden" role="dialog" aria-modal="true"
    aria-labelledby="kategori-title">
    <div class="modal-box max-w-md w-full max-h-[92vh] flex flex-col">
      <!-- Header -->
      <div class="flex items-center justify-between mb-5 shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-primary-100 rounded-xl flex items-center justify-center">
            <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
            </svg>
          </div>
          <div>
            <h2 id="kategori-title" class="font-heading font-black text-xl text-gray-900">Kelola Kategori</h2>
            <p class="text-xs text-gray-400">Tambah, edit, atau hapus kategori produk</p>
          </div>
        </div>
        <button class="modal-close-btn-sm" onclick="tutupModal('modal-kategori')" aria-label="Tutup">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Form tambah kategori -->
      <div class="shrink-0 mb-4">
        <div class="flex gap-2">
          <input id="input-kategori-baru" type="text" placeholder="Nama kategori baru..."
            class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 transition" />
          <button id="btn-tambah-kategori" onclick="tambahKategori()"
            class="inline-flex items-center gap-1.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-sm px-4 py-2.5 rounded-xl transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span id="btn-tambah-kategori-label">Tambah</span>
          </button>
        </div>
        <p id="kategori-error" class="hidden text-xs text-red-500 mt-2 bg-red-50 px-3 py-1.5 rounded-lg"></p>
      </div>

      <!-- Daftar kategori -->
      <div id="daftar-kategori" class="overflow-y-auto flex-1 space-y-2">
        <!-- diisi JS -->
      </div>

      <!-- Info -->
      <p class="text-xs text-gray-400 mt-4 shrink-0 text-center">
        Perubahan kategori langsung tersinkron ke semua form produk.
      </p>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Konfirmasi Hapus Kategori (Admin)
════════════════════════════════════════════════════════ -->
  <div id="modal-hapus-kategori" class="modal-overlay hidden" role="dialog" aria-modal="true">
    <div class="modal-box max-w-sm w-full text-center">
      <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-7 h-7 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
      </div>
      <h2 class="font-heading font-black text-xl text-gray-900 mb-2">Hapus Kategori?</h2>
      <p class="text-gray-500 text-sm mb-1">Anda akan menghapus kategori:</p>
      <p id="hapus-nama-kategori" class="font-semibold text-gray-800 text-base mb-3"></p>
      <p class="text-xs text-amber-600 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2 mb-6">
        ⚠️ Produk yang menggunakan kategori ini tidak akan terpengaruh, namun kategori tidak akan tersedia di filter.
      </p>
      <div class="flex gap-3">
        <button onclick="tutupModal('modal-hapus-kategori')"
          class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl transition-all">
          Batal
        </button>
        <button id="btn-konfirmasi-hapus-kategori" onclick="konfirmasiHapusKategori()"
          class="flex-1 bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition-all flex items-center justify-center gap-2">
          <span id="hapus-kat-btn-text">Ya, Hapus</span>
          <svg id="hapus-kat-spinner" class="hidden animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     MODAL: Konflik Vendor (Multi-Vendor Checkout)
════════════════════════════════════════════════════════ -->
  <div id="modal-vendor-konflik" class="modal-overlay hidden" role="dialog" aria-modal="true"
    aria-labelledby="vendor-konflik-title">
    <div class="modal-box max-w-lg w-full max-h-[92vh] flex flex-col">

      <!-- Header -->
      <div class="shrink-0 mb-5">
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center shrink-0">
              <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <div>
              <h2 id="vendor-konflik-title" class="font-heading font-black text-lg text-gray-900">Pesanan dari Beberapa Penjual</h2>
              <p class="text-xs text-gray-400 mt-0.5">Checkout harus dilakukan per penjual secara bergantian</p>
            </div>
          </div>
          <button class="modal-close-btn-sm shrink-0" onclick="tutupModal('modal-vendor-konflik')" aria-label="Tutup">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Banner info -->
        <div class="mt-4 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 flex items-start gap-2.5">
          <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
              clip-rule="evenodd" />
          </svg>
          <p class="text-xs text-amber-700 leading-relaxed">
            Keranjang Anda berisi produk dari <strong>beberapa penjual berbeda</strong>.
            Pesan ke masing-masing penjual secara bergantian dengan menekan tombol
            <span class="inline-flex items-center gap-1 bg-wa text-white text-[10px] font-bold px-1.5 py-0.5 rounded-md">Pesan</span>
            di bawah ini.
          </p>
        </div>
      </div>

      <!-- Daftar grup vendor (diisi JS) -->
      <div id="vendor-konflik-list" class="overflow-y-auto flex-1 space-y-1 pr-0.5">
        <!-- diisi oleh tampilkanModalVendorKonflik() -->
      </div>

      <!-- Footer -->
      <div class="shrink-0 pt-4 mt-4 border-t border-gray-100">
        <button onclick="tutupModal('modal-vendor-konflik')"
          class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl transition-all text-sm">
          Kembali ke Keranjang
        </button>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════════
     TOAST NOTIFICATION
════════════════════════════════════════════════════════ -->
  <div id="toast-container" class="fixed top-20 right-4 z-[9999] flex flex-col gap-2 pointer-events-none"></div>

  <!-- JavaScript -->
  <script src="js/script.js"></script>
</body>

</html>