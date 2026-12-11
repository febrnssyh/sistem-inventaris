<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/Login/koneksi.php';

require_auth();

$allowedTabs = ['katalog', 'keranjang', 'profil'];
$tab = (string) ($_GET['tab'] ?? 'katalog');
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'katalog';
}

$hasProdukTable = db_table_exists($conn, 'produk');
$hasUserTable = db_table_exists($conn, 'user');

$products = [];
$categories = [];
$profile = null;

if ($conn && $hasProdukTable) {
    $res = @mysqli_query($conn, 'SELECT id, kode_produk, nama_produk, kategori, harga, stok, satuan FROM produk ORDER BY nama_produk ASC');
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $products[] = $row;
            $cat = (string) $row['kategori'];
            if ($cat !== '' && !in_array($cat, $categories, true)) {
                $categories[] = $cat;
            }
        }
        mysqli_free_result($res);
    }
    sort($categories);
}

if ($conn && $hasUserTable && $tab === 'profil') {
    $uname = current_username();
    $stmt = $conn->prepare('SELECT username, email, phone, role FROM user WHERE username = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('s', $uname);
        $stmt->execute();
        $res = $stmt->get_result();
        $profile = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    }
}

$pageTitles = [
    'katalog'   => 'Katalog Produk',
    'keranjang' => 'Daftar Belanja',
    'profil'    => 'Profil Akun',
];
$pageTitle = $pageTitles[$tab];
$topbarTitle = $pageTitles[$tab];
$sidebarRole = 'Member';
$activeNav = 'member-' . $tab;
$flash = get_flash();

require dirname(__DIR__) . '/components/header.php';
?>
<div class="app-shell" id="appShell">
  <?php require dirname(__DIR__) . '/components/sidebar.php'; ?>

  <div class="app-main">
    <?php require dirname(__DIR__) . '/components/navbar.php'; ?>

    <main class="page-content" id="mainContent">
      <?php require dirname(__DIR__) . '/components/flash.php'; ?>

      <div class="page-header animate-enter">
        <div>
          <?php if ($tab === 'katalog'): ?>
            <h1>Katalog WakiyoMart</h1>
            <p class="page-subtitle">Halo, <?= e(current_username()) ?>. Cek harga dan ketersediaan stok barang hari ini.</p>
          <?php elseif ($tab === 'keranjang'): ?>
            <h1>Daftar Belanja Anda</h1>
            <p class="page-subtitle">Atur jumlah barang dan lihat estimasi total belanja sebelum ke kasir.</p>
          <?php else: ?>
            <h1>Profil Akun Member</h1>
            <p class="page-subtitle">Informasi akun yang tersimpan di database WakiyoMart.</p>
          <?php endif; ?>
        </div>

        <div class="page-header-actions">
          <?php if ($tab === 'katalog'): ?>
            <a class="btn btn-secondary" href="<?= e(app_url('/Member/index.php?tab=keranjang')) ?>">
              <span>Buka Daftar Belanja</span>
              <span class="badge badge--success tabular-nums" data-cart-count hidden>0</span>
            </a>
          <?php elseif ($tab === 'keranjang'): ?>
            <a class="btn btn-secondary" href="<?= e(app_url('/Member/index.php')) ?>">Kembali ke Katalog</a>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($tab === 'katalog'): ?>
        <?php if (!$conn): ?>
          <section class="panel animate-enter" aria-label="Status koneksi database">
            <div class="state-box state-box--error">
              <div class="state-icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"/>
                  <line x1="12" y1="8" x2="12" y2="12"/>
                  <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
              </div>
              <h2 class="state-title">Katalog tidak dapat dimuat</h2>
              <p class="state-desc">Koneksi ke database mart gagal: <?= e($db_error) ?>. Hubungi administrator toko atau aktifkan MySQL lokal.</p>
            </div>
          </section>
        <?php elseif (!$hasProdukTable): ?>
          <section class="panel animate-enter">
            <div class="state-box state-box--error">
              <h2 class="state-title">Tabel produk belum tersedia</h2>
              <p class="state-desc">Administrator perlu mengimpor skema <code>database/mart.sql</code> agar katalog produk dapat ditampilkan.</p>
            </div>
          </section>
        <?php elseif (count($products) === 0): ?>
          <section class="panel animate-enter">
            <div class="state-box">
              <h2 class="state-title">Belum ada produk di katalog</h2>
              <p class="state-desc">Stok produk belum ditambahkan oleh administrator. Silakan cek kembali nanti.</p>
            </div>
          </section>
        <?php else: ?>
          <section class="panel animate-enter" style="margin-bottom:1.25rem;" aria-label="Filter katalog">
            <div class="panel-header" style="border-bottom:0;">
              <div>
                <h2 class="panel-title">Telusuri Produk</h2>
                <p class="panel-subtitle tabular-nums"><?= e(count($products)) ?> produk tersedia di katalog</p>
              </div>
              <div class="toolbar">
                <label class="sr-only" for="catalogSearch">Cari produk</label>
                <input id="catalogSearch" type="search" class="input" placeholder="Cari nama atau kode produk...">
                <label class="sr-only" for="catalogCategory">Filter kategori</label>
                <select id="catalogCategory" class="select">
                  <option value="">Semua kategori</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= e(strtolower($cat)) ?>"><?= e($cat) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </section>

          <section class="catalog-grid animate-enter" aria-label="Daftar produk">
            <?php foreach ($products as $p): ?>
              <?php
                $stokInt = (int) $p['stok'];
                if ($stokInt <= 0) {
                    $badgeClass = 'badge--danger';
                    $badgeText = 'Habis';
                } elseif ($stokInt <= 10) {
                    $badgeClass = 'badge--warning';
                    $badgeText = 'Sisa ' . $stokInt;
                } else {
                    $badgeClass = 'badge--success';
                    $badgeText = 'Stok ' . $stokInt;
                }
                $searchBlob = $p['kode_produk'] . ' ' . $p['nama_produk'] . ' ' . $p['kategori'];
              ?>
              <article
                class="product-card"
                data-catalog-card
                data-search="<?= e($searchBlob) ?>"
                data-filter="<?= e(strtolower((string) $p['kategori'])) ?>"
              >
                <div>
                  <div class="product-card-top">
                    <span class="product-category"><?= e($p['kategori']) ?></span>
                    <span class="badge <?= e($badgeClass) ?> tabular-nums"><?= e($badgeText) ?></span>
                  </div>
                  <h3 class="product-name"><?= e($p['nama_produk']) ?></h3>
                  <div class="product-code">Kode: <?= e($p['kode_produk']) ?></div>
                </div>

                <div>
                  <div class="product-price-row">
                    <span class="product-price tabular-nums"><?= e(format_rupiah((int) $p['harga'])) ?></span>
                    <span class="product-unit">per <?= e($p['satuan']) ?></span>
                  </div>
                  <button
                    type="button"
                    class="btn btn-primary btn-block"
                    style="margin-top:0.875rem;"
                    data-add-to-cart
                    data-id="<?= e($p['id']) ?>"
                    data-kode="<?= e($p['kode_produk']) ?>"
                    data-nama="<?= e($p['nama_produk']) ?>"
                    data-harga="<?= e($p['harga']) ?>"
                    data-stok="<?= e($stokInt) ?>"
                    <?= $stokInt <= 0 ? 'disabled' : '' ?>
                  >
                    <?= $stokInt <= 0 ? 'Stok Habis' : 'Tambah ke Daftar Belanja' ?>
                  </button>
                </div>
              </article>
            <?php endforeach; ?>
          </section>

          <section class="panel" id="catalogSearchEmpty" hidden style="margin-top:1rem;">
            <div class="state-box">
              <h3 class="state-title">Produk tidak ditemukan</h3>
              <p class="state-desc">Tidak ada produk yang sesuai dengan pencarian atau kategori yang dipilih.</p>
            </div>
          </section>
        <?php endif; ?>

      <?php elseif ($tab === 'keranjang'): ?>
        <section class="panel animate-enter" aria-labelledby="cartHeading">
          <div class="panel-header">
            <div>
              <h2 class="panel-title" id="cartHeading">Item Pilihan</h2>
              <p class="panel-subtitle">Daftar belanja disimpan secara lokal di browser Anda.</p>
            </div>
          </div>

          <div class="table-scroll">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Produk</th>
                  <th class="col-num">Harga Satuan</th>
                  <th>Jumlah</th>
                  <th class="col-num">Subtotal</th>
                  <th class="col-num">Aksi</th>
                </tr>
              </thead>
              <tbody id="cartTableBody"></tbody>
            </table>
          </div>

          <div class="state-box" id="cartEmptyState">
            <h3 class="state-title">Daftar belanja masih kosong</h3>
            <p class="state-desc">Pilih produk dari katalog terlebih dahulu untuk menghitung estimasi belanja Anda.</p>
            <a class="btn btn-primary" href="<?= e(app_url('/Member/index.php')) ?>">Lihat Katalog Produk</a>
          </div>

          <div class="panel-header" id="cartSummaryBar" hidden style="border-top:1px solid var(--border-subtle);border-bottom:0;">
            <div>
              <span class="metric-label">Estimasi Total Belanja</span>
              <div class="metric-value tabular-nums" id="cartGrandTotal">Rp 0</div>
            </div>
            <div class="page-header-actions">
              <button type="button" class="btn btn-ghost-danger" id="clearCartBtn">Kosongkan Daftar</button>
            </div>
          </div>
        </section>

      <?php else: ?>
        <section class="panel animate-enter" aria-labelledby="profileHeading">
          <div class="panel-header">
            <div>
              <h2 class="panel-title" id="profileHeading">Informasi Akun</h2>
              <p class="panel-subtitle">Detail akun yang sedang aktif di sesi WakiyoMart.</p>
            </div>
            <a class="btn btn-secondary" href="<?= e(app_url('/Login/logout.php')) ?>">Keluar dari Akun</a>
          </div>

          <?php if ($profile): ?>
            <dl class="profile-grid">
              <div class="profile-item">
                <dt>Username</dt>
                <dd><?= e($profile['username']) ?></dd>
              </div>
              <div class="profile-item">
                <dt>Peran Akun</dt>
                <dd><?= e($profile['role'] ?? current_role()) ?></dd>
              </div>
              <div class="profile-item">
                <dt>Alamat Email</dt>
                <dd><?= e($profile['email']) ?></dd>
              </div>
              <div class="profile-item">
                <dt>Nomor Telepon</dt>
                <dd class="tabular-nums"><?= e($profile['phone']) ?></dd>
              </div>
            </dl>
          <?php else: ?>
            <div class="state-box">
              <h3 class="state-title">Detail lengkap profil tidak tersedia</h3>
              <p class="state-desc">Anda masuk sebagai <strong><?= e(current_username()) ?></strong> (<?= e(current_role()) ?>). Pastikan database <code>mart</code> terhubung untuk menampilkan email dan telepon.</p>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>
    </main>

    <?php
    $withAppFooter = true;
    require dirname(__DIR__) . '/components/footer.php';
    ?>
  </div>
</div>
<?php
if ($conn) {
    $conn->close();
}
