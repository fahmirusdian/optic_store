<?php
require_once 'database.php';
$db = new Database();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];
$produk = $db->getProduk($id);

if (!$produk) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $kategori  = $_POST['kategori'] ?? '';
    $harga     = (int) str_replace('.', '', $_POST['harga'] ?? '0');
    $stok      = (int) ($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama && $kategori && $harga > 0) {
        if ($db->updateProduk($id, $nama, $kategori, $harga, $stok, $deskripsi)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Gagal memperbarui data. Silakan coba lagi.";
        }
    } else {
        $error = "Nama, kategori, dan harga wajib diisi.";
    }
}

$val = [
    'nama'      => $_POST['nama']      ?? $produk['nama'],
    'kategori'  => $_POST['kategori']  ?? $produk['kategori'],
    'harga'     => $_POST['harga']     ?? $produk['harga'],
    'stok'      => $_POST['stok']      ?? $produk['stok'],
    'deskripsi' => $_POST['deskripsi'] ?? $produk['deskripsi'],
];

require_once 'layout/web_header.php';
?>

<section class="max-w-2xl mx-auto px-4 sm:px-8 py-14">

  <!-- Breadcrumb -->
  <nav class="flex items-center gap-2 text-xs text-gray-400 mb-8">
    <a href="index.php" class="hover:text-navy-700 transition-colors">Katalog</a>
    <span>›</span>
    <span class="text-navy-800 font-medium">Edit Produk</span>
  </nav>

  <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">

    <!-- Card header -->
    <div class="px-8 py-7 border-b border-stone-200 flex items-center gap-3">
      <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#92400e" stroke-width="2.2">
          <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
          <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
        </svg>
      </div>
      <div>
        <h2 class="font-display text-xl font-bold text-navy-900">Edit Produk</h2>
        <p class="text-gray-400 text-xs mt-0.5">
          Memperbarui: <span class="font-medium text-navy-800"><?= htmlspecialchars($produk['nama']) ?></span>
        </p>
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
                 value="<?= htmlspecialchars($val['nama']) ?>" required>
        </div>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1.5">
            Kategori <span class="text-red-400">*</span>
          </label>
          <select name="kategori"
                  class="w-full border border-stone-200 rounded-lg px-4 py-3 text-sm bg-stone-50 focus:bg-white transition" required>
            <option value="" disabled>Pilih kategori...</option>
            <?php
              $kategoriList = ['Kacamata Minus', 'Kacamata Plus', 'Kacamata Sunglasses', 'Lensa Kontak', 'Aksesori Optik', 'Lainnya'];
              foreach ($kategoriList as $k):
                $sel = ($val['kategori'] === $k) ? 'selected' : '';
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
                   value="<?= htmlspecialchars($val['harga']) ?>" required>
          </div>
          <div>
            <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1.5">Stok</label>
            <input type="number" name="stok" placeholder="0" min="0"
                   class="w-full border border-stone-200 rounded-lg px-4 py-3 text-sm bg-stone-50 focus:bg-white transition"
                   value="<?= htmlspecialchars($val['stok']) ?>">
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1.5">Deskripsi Produk</label>
          <textarea name="deskripsi" rows="4" placeholder="Tuliskan deskripsi singkat produk..."
                    class="w-full border border-stone-200 rounded-lg px-4 py-3 text-sm bg-stone-50 focus:bg-white transition resize-none"><?= htmlspecialchars($val['deskripsi']) ?></textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
          <button type="submit" class="btn-gold flex-1 py-3 rounded-lg font-semibold text-sm">
            Simpan Perubahan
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
