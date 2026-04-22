<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maroon Optik — Kacamata & Lensa Premium</title>
  <?php require_once './partials/head.php' ?>
</head>
<body class="dot-bg min-h-screen text-navy-800">

<!-- NAVBAR -->
<header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-stone-200 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 flex items-center justify-between h-16">

    <!-- Logo -->
    <a href="index.php" class="flex items-center gap-3 group">
      <div class="w-8 h-8 bg-navy-700 rounded-lg flex items-center justify-center">
        <!-- glasses icon -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="6" cy="14" r="4"/><circle cx="18" cy="14" r="4"/>
          <path d="M2 14a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4"/>
          <line x1="10" y1="14" x2="14" y2="14"/>
        </svg>
      </div>
      <span class="font-display text-xl font-semibold text-navy-900 group-hover:text-gold-500 transition-colors tracking-wide">
        Maroon<span class="text-gold-500">Optik</span>
      </span>
    </a>

    <!-- Nav Links -->
    <nav class="hidden sm:flex items-center gap-6 text-sm font-medium text-navy-700">
      <a href="index.php" class="hover:text-navy-900 transition-colors">Katalog</a>
      <a href="tambah.php" class="btn-primary px-4 py-2 rounded-lg text-sm font-medium">
        + Tambah Produk
      </a>
    </nav>

    <!-- Mobile toggle -->
    <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
            class="sm:hidden p-2 rounded-lg hover:bg-stone-100 transition">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="3" y1="6" x2="21" y2="6"/>
        <line x1="3" y1="12" x2="21" y2="12"/>
        <line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="hidden sm:hidden bg-white border-t border-stone-200 px-4 py-3 space-y-2 text-sm">
    <a href="index.php" class="block py-2 font-medium hover:text-navy-700">Katalog</a>
    <a href="tambah.php" class="block btn-primary text-center py-2 rounded-lg font-medium">+ Tambah Produk</a>
  </div>
</header>

<main>
