<?php
require_once 'database.php';
$db = new Database();

// Hapus produk
if (isset($_POST['delete_id'])) {
    $db->deleteProduk((int)$_POST['delete_id']);
    header("Location: index.php");
    exit();
}

$produkList = $db->getAllProduk();

function kategoriColor($kat) {
    $map = [
        'Kacamata Minus'      => 'bg-blue-100 text-blue-800',
        'Kacamata Plus'       => 'bg-emerald-100 text-emerald-800',
        'Kacamata Sunglasses' => 'bg-amber-100 text-amber-800',
        'Lensa Kontak'        => 'bg-violet-100 text-violet-800',
        'Aksesori Optik'      => 'bg-rose-100 text-rose-800',
        'Lainnya'             => 'bg-gray-100 text-gray-600',
    ];
    return $map[$kat] ?? 'bg-gray-100 text-gray-600';
}

require_once 'layout/web_header.php';
?>

<!-- HERO -->
<section class="bg-navy-900 text-white relative overflow-hidden">
  <!-- Decorative diagonal lines -->
  <div class="absolute inset-0 opacity-5 pointer-events-none"
       style="background-image: repeating-linear-gradient(-55deg, #c9a227 0, #c9a227 1px, transparent 0, transparent 40px); background-size: 60px 60px;">
  </div>
  <!-- Gold accent bar -->
  <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-gold-500 via-gold-300 to-gold-500"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-8 py-16 sm:py-24 relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-10">
    <div>
      <p class="text-gold-400 text-xs font-semibold uppercase tracking-widest mb-3">
        Maroon Company — Divisi Optik
      </p>
      <h1 class="font-display text-4xl sm:text-6xl font-bold leading-tight mb-5 max-w-xl">
        Lihat Dunia Lebih <em class="text-gold-400 not-italic">Jelas & Gaya</em>
      </h1>
      <p class="text-white/60 max-w-md text-base leading-relaxed mb-8">
        Koleksi kacamata dan lensa premium untuk semua kebutuhan penglihatan Anda. Didukung oleh ahli optometri berpengalaman.
      </p>
      <div class="flex items-center gap-5">
        <a href="tambah.php" class="btn-gold px-6 py-3 rounded-lg font-semibold text-sm inline-flex items-center gap-2">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
          </svg>
          Tambah Produk
        </a>
        <span class="text-white/40 text-sm"><?= count($produkList) ?> produk tersedia</span>
      </div>
    </div>

    <!-- Decorative glasses icon -->
    <div class="hidden sm:flex items-center justify-center w-48 h-48 rounded-full bg-navy-800 border border-white/10 flex-shrink-0">
      <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#c9a227" stroke-width="1" stroke-linecap="round">
        <circle cx="6" cy="14" r="4"/><circle cx="18" cy="14" r="4"/>
        <path d="M2 14a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4"/>
        <line x1="10" y1="14" x2="14" y2="14"/>
      </svg>
    </div>
  </div>
</section>

<!-- PRODUK GRID -->
<section class="max-w-7xl mx-auto px-4 sm:px-8 py-14">

  <?php if (empty($produkList)): ?>
    <div class="text-center py-24">
      <div class="w-16 h-16 bg-stone-200 rounded-full flex items-center justify-center mx-auto mb-5">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5" stroke-linecap="round">
          <circle cx="6" cy="14" r="4"/><circle cx="18" cy="14" r="4"/>
          <path d="M2 14a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4"/>
          <line x1="10" y1="14" x2="14" y2="14"/>
        </svg>
      </div>
      <h3 class="font-display text-2xl text-navy-800 mb-2">Katalog Masih Kosong</h3>
      <p class="text-sm text-gray-400 mb-6">Mulai tambahkan produk optik pertama ke katalog.</p>
      <a href="tambah.php" class="btn-primary px-5 py-2.5 rounded-lg text-sm font-medium inline-block">+ Tambah Produk</a>
    </div>

  <?php else: ?>

    <div class="flex items-center justify-between mb-8">
      <h2 class="font-display text-2xl text-navy-900">Katalog Produk</h2>
      <span class="text-xs text-gray-400"><?= count($produkList) ?> item</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($produkList as $p): ?>
      <div class="card-hover bg-white rounded-2xl border border-stone-200 overflow-hidden flex flex-col">

        <!-- Placeholder image area -->
        <div class="bg-navy-50 h-44 flex items-center justify-center relative border-b border-stone-200">
          <div class="w-20 h-20 flex items-center justify-center opacity-20">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#1e2850" stroke-width="1" stroke-linecap="round">
              <circle cx="6" cy="14" r="4"/><circle cx="18" cy="14" r="4"/>
              <path d="M2 14a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4"/>
              <line x1="10" y1="14" x2="14" y2="14"/>
            </svg>
          </div>
          <!-- Stok badge -->
          <span class="absolute top-3 right-3 text-xs font-semibold px-2.5 py-1 rounded-full
            <?= $p['stok'] > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600' ?>">
            <?= $p['stok'] > 0 ? 'Stok: ' . (int)$p['stok'] : 'Habis' ?>
          </span>
        </div>

        <div class="p-5 flex flex-col flex-1">
          <span class="tag-pill <?= kategoriColor($p['kategori']) ?> mb-3">
            <?= htmlspecialchars($p['kategori']) ?>
          </span>

          <h3 class="font-display text-lg font-semibold text-navy-900 mb-1 leading-snug">
            <?= htmlspecialchars($p['nama']) ?>
          </h3>
          <p class="text-sm text-gray-400 leading-relaxed mb-4 flex-1 line-clamp-2">
            <?= $p['deskripsi'] ? htmlspecialchars($p['deskripsi']) : 'Tidak ada deskripsi.' ?>
          </p>

          <p class="font-display text-xl font-bold text-navy-700 mb-4">
            Rp <?= number_format($p['harga'], 0, ',', '.') ?>
          </p>

          <div class="flex items-center gap-2 mt-auto">
            <a href="edit.php?id=<?= $p['id'] ?>"
               class="flex-1 text-center text-sm font-medium border border-stone-200 hover:border-navy-400 hover:text-navy-700 py-2 rounded-lg transition-colors">
              Edit
            </a>
            <form method="POST" action="" class="flex-1"
                  onsubmit="return confirm('Hapus produk \'<?= htmlspecialchars($p['nama'], ENT_QUOTES) ?>\'?')">
              <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
              <button type="submit"
                      class="w-full text-sm font-medium text-red-500 border border-red-200 hover:bg-red-50 py-2 rounded-lg transition-colors">
                Hapus
              </button>
            </form>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Summary bar -->
    <div class="mt-10 flex flex-wrap gap-4 text-sm text-gray-400 border-t border-stone-200 pt-6">
      <span>Total produk: <strong class="text-navy-800"><?= count($produkList) ?></strong></span>
      <span>·</span>
      <span>Total stok: <strong class="text-navy-800"><?= array_sum(array_column($produkList, 'stok')) ?></strong> unit</span>
    </div>

  <?php endif; ?>
</section>

<?php require_once 'layout/web_footer.php' ?>
