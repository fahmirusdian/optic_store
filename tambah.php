<?php
require_once 'database.php';
$db = new Database();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $kategori  = $_POST['kategori'] ?? '';
    $harga     = (int) str_replace('.', '', $_POST['harga'] ?? '0');
    $stok      = (int) ($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama && $kategori && $harga > 0) {
        if ($db->insertProduk($nama, $kategori, $harga, $stok, $deskripsi)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Gagal menyimpan data. Silakan coba lagi.";
        }
    } else {
        $error = "Nama, kategori, dan harga wajib diisi.";
    }
}

require_once 'layout/web_header.php';
?>

<section class="max-w-2xl mx-auto px-4 sm:px-8 py-14">

  <!-- Breadcrumb -->
  <nav class="flex items-center gap-2 text-xs text-gray-400 mb-8">
    <a href="index.php" class="hover:text-navy-700 transition-colors">Katalog</a>
    <span>›</span>
    <span class="text-navy-800 font-medium">Tambah Produk</span>
  </nav>

  <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">

    <!-- Card header -->
    <div class="bg-navy-900 px-8 py-7">
      <!-- Gold top accent -->
      <div class="absolute top-0 left-0 right-0 h-0.5 bg-gold-500"></div>
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gold-500 rounded-xl flex items-center justify-center flex-shrink-0">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
          </svg>
        </div>
        <div>
          <h2 class="font-display text-xl font-bold text-white">Tambah Produk Baru</h2>
          <p class="text-white/50 text-xs mt-0.5">Lengkapi informasi produk optik di bawah ini</p>
        </div>
      </div>
    </div>

    <!-- Form body -->
    <div class="px-8 py-8">

      <?php if ($error): ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="space-y-5">

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1.5">
            Nama Produk <span class="text-red-400">*</span>
          </label>
          <input type="text" name="nama" placeholder="e.g. Frame Titanium Rayban RB3025"
                 class="w-full border border-stone-200 rounded-lg px-4 py-3 text-sm bg-stone-50 focus:bg-white transition"
                 value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
        </div>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1.5">
            Kategori <span class="text-red-400">*</span>
          </label>
          <select name="kategori"
                  class="w-full border border-stone-200 rounded-lg px-4 py-3 text-sm bg-stone-50 focus:bg-white transition" required>
            <option value="" disabled <?= empty($_POST['kategori']) ? 'selected' : '' ?>>Pilih kategori...</option>
            <?php
              $kategoriList = ['Kacamata Minus', 'Kacamata Plus', 'Kacamata Sunglasses', 'Lensa Kontak', 'Aksesori Optik', 'Lainnya'];
              foreach ($kategoriList as $k):
                $sel = (($_POST['kategori'] ?? '') === $k) ? 'selected' : '';
            ?>
              <option value="<?= $k ?>" <?= $sel ?>><?= $k ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1.5">
              Harga (Rp) <span class="text-red-400">*</span>
            </label>
            <input type="number" name="harga" placeholder="0" min="0"
                   class="w-full border border-stone-200 rounded-lg px-4 py-3 text-sm bg-stone-50 focus:bg-white transition"
                   value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>" required>
          </div>
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1.5">Stok</label>
            <input type="number" name="stok" placeholder="0" min="0"
                   class="w-full border border-stone-200 rounded-lg px-4 py-3 text-sm bg-stone-50 focus:bg-white transition"
                   value="<?= htmlspecialchars($_POST['stok'] ?? '0') ?>">
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1.5">Deskripsi Produk</label>
          <textarea name="deskripsi" rows="4" placeholder="Tuliskan deskripsi singkat produk..."
                    class="w-full border border-stone-200 rounded-lg px-4 py-3 text-sm bg-stone-50 focus:bg-white transition resize-none"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
          <button type="submit" class="btn-primary flex-1 py-3 rounded-lg font-semibold text-sm">
            Simpan Produk
          </button>
          <a href="index.php"
             class="flex-1 text-center py-3 rounded-lg text-sm font-medium border border-stone-200 hover:bg-stone-100 transition-colors text-gray-600">
            Batal
          </a>
        </div>

      </form>
    </div>
  </div>
</section>

<?php require_once 'layout/web_footer.php' ?>
