<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/Login/koneksi.php';

require_auth('Administrator');

$allowedTabs = ['overview', 'produk', 'users'];
$tab = (string) ($_GET['tab'] ?? 'overview');
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'overview';
}

$hasProdukTable = db_table_exists($conn, 'produk');
$hasUserTable = db_table_exists($conn, 'user');
$userHasId = db_column_exists($conn, 'user', 'id');
$userHasRole = db_column_exists($conn, 'user', 'role');

/* Handle CRUD POST actions */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $returnTab = (string) ($_POST['return_tab'] ?? $tab);
    if (!in_array($returnTab, $allowedTabs, true)) {
        $returnTab = 'overview';
    }
    $redirectUrl = '/Admin/index.php' . ($returnTab !== 'overview' ? '?tab=' . $returnTab : '');

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.');
        redirect_to($redirectUrl);
    }

    if (!$conn) {
        set_flash('error', 'Database mart tidak terhubung: ' . $db_error);
        redirect_to($redirectUrl);
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create_product' && $hasProdukTable) {
        $kode = strtoupper(trim((string) ($_POST['kode_produk'] ?? '')));
        $nama = trim((string) ($_POST['nama_produk'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? 'Sembako'));
        $harga = max(0, (int) ($_POST['harga'] ?? 0));
        $stok = max(0, (int) ($_POST['stok'] ?? 0));
        $satuan = trim((string) ($_POST['satuan'] ?? 'pcs'));

        if ($kode === '' || $nama === '') {
            set_flash('error', 'Kode produk dan nama produk wajib diisi.');
            redirect_to($redirectUrl);
        }

        $stmt = $conn->prepare('INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok, satuan) VALUES (?, ?, ?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('sssiis', $kode, $nama, $kategori, $harga, $stok, $satuan);
            if ($stmt->execute()) {
                set_flash('success', 'Produk "' . $nama . '" berhasil ditambahkan.');
            } else {
                set_flash('error', 'Gagal menambah produk: ' . $stmt->error);
            }
            $stmt->close();
        }
        redirect_to($redirectUrl);
    }

    if ($action === 'update_product' && $hasProdukTable) {
        $id = (int) ($_POST['id'] ?? 0);
        $kode = strtoupper(trim((string) ($_POST['kode_produk'] ?? '')));
        $nama = trim((string) ($_POST['nama_produk'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? 'Sembako'));
        $harga = max(0, (int) ($_POST['harga'] ?? 0));
        $stok = max(0, (int) ($_POST['stok'] ?? 0));
        $satuan = trim((string) ($_POST['satuan'] ?? 'pcs'));

        if ($id <= 0 || $kode === '' || $nama === '') {
            set_flash('error', 'Data produk tidak lengkap.');
            redirect_to($redirectUrl);
        }

        $stmt = $conn->prepare('UPDATE produk SET kode_produk = ?, nama_produk = ?, kategori = ?, harga = ?, stok = ?, satuan = ? WHERE id = ?');
        if ($stmt) {
            $stmt->bind_param('sssiisi', $kode, $nama, $kategori, $harga, $stok, $satuan, $id);
            if ($stmt->execute()) {
                set_flash('success', 'Perubahan produk "' . $nama . '" berhasil disimpan.');
            } else {
                set_flash('error', 'Gagal memperbarui produk: ' . $stmt->error);
            }
            $stmt->close();
        }
        redirect_to($redirectUrl);
    }

    if ($action === 'delete_product' && $hasProdukTable) {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare('DELETE FROM produk WHERE id = ?');
            if ($stmt) {
                $stmt->bind_param('i', $id);
                if ($stmt->execute()) {
                    set_flash('success', 'Produk berhasil dihapus dari inventaris.');
                } else {
                    set_flash('error', 'Gagal menghapus produk: ' . $stmt->error);
                }
                $stmt->close();
            }
        }
        redirect_to($redirectUrl);
    }

    if ($action === 'update_user_role' && $hasUserTable && $userHasRole) {
        $targetUsername = trim((string) ($_POST['target_username'] ?? ''));
        $newRole = (string) ($_POST['role'] ?? 'Member');
        if (!in_array($newRole, ['Administrator', 'Member'], true)) {
            $newRole = 'Member';
        }

        if ($targetUsername === current_username()) {
            set_flash('warning', 'Peran akun yang sedang digunakan tidak dapat diubah dari sini.');
            redirect_to('/Admin/index.php?tab=users');
        }

        $stmt = $conn->prepare('UPDATE user SET role = ? WHERE username = ?');
        if ($stmt) {
            $stmt->bind_param('ss', $newRole, $targetUsername);
            if ($stmt->execute()) {
                set_flash('success', 'Peran pengguna "' . $targetUsername . '" diperbarui menjadi ' . $newRole . '.');
            } else {
                set_flash('error', 'Gagal memperbarui peran: ' . $stmt->error);
            }
            $stmt->close();
        }
        redirect_to('/Admin/index.php?tab=users');
    }

    if ($action === 'delete_user' && $hasUserTable) {
        $targetKey = trim((string) ($_POST['id'] ?? ''));
        if ($targetKey === '' || $targetKey === current_username()) {
            set_flash('warning', 'Akun yang sedang aktif tidak dapat dihapus.');
            redirect_to('/Admin/index.php?tab=users');
        }

        $stmt = $conn->prepare('DELETE FROM user WHERE username = ?');
        if ($stmt) {
            $stmt->bind_param('s', $targetKey);
            if ($stmt->execute()) {
                set_flash('success', 'Akun pengguna "' . $targetKey . '" berhasil dihapus.');
            } else {
                set_flash('error', 'Gagal menghapus pengguna: ' . $stmt->error);
            }
            $stmt->close();
        }
        redirect_to('/Admin/index.php?tab=users');
    }
}

/* Query live data from mart */
$products = [];
$users = [];
$lowStockCount = 0;
$outOfStockCount = 0;
$totalUnits = 0;
$totalMembers = 0;
$totalAdmins = 0;

if ($conn && $hasProdukTable) {
    $res = @mysqli_query($conn, 'SELECT id, kode_produk, nama_produk, kategori, harga, stok, satuan FROM produk ORDER BY id DESC');
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $products[] = $row;
            $stokVal = (int) $row['stok'];
            $totalUnits += $stokVal;
            if ($stokVal <= 0) {
                $outOfStockCount++;
            } elseif ($stokVal <= 10) {
                $lowStockCount++;
            }
        }
        mysqli_free_result($res);
    }
}

if ($conn && $hasUserTable) {
    $selectCols = $userHasRole
        ? 'username, email, phone, role'
        : "username, email, phone, 'Member' AS role";
    $res = @mysqli_query($conn, "SELECT {$selectCols} FROM user ORDER BY username ASC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $users[] = $row;
            if (($row['role'] ?? 'Member') === 'Administrator') {
                $totalAdmins++;
            } else {
                $totalMembers++;
            }
        }
        mysqli_free_result($res);
    }
}

$pageTitles = [
    'overview' => 'Dashboard Admin',
    'produk'   => 'Inventaris Produk',
    'users'    => 'Data Pengguna',
];
$pageTitle = $pageTitles[$tab];
$topbarTitle = $pageTitles[$tab];
$sidebarRole = 'Administrator';
$activeNav = 'admin-' . $tab;
$csrf = csrf_token();
$flash = get_flash();
$categories = ['Sembako', 'Minuman', 'Makanan Ringan', 'Kebutuhan Rumah', 'Produk Segar', 'Lainnya'];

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
          <?php if ($tab === 'overview'): ?>
            <h1>Halo, <?= e(current_username()) ?></h1>
            <p class="page-subtitle">Ringkasan inventaris dan pengguna WakiyoMart per <?= e(format_indonesian_date()) ?>.</p>
          <?php elseif ($tab === 'produk'): ?>
            <h1>Inventaris Produk</h1>
            <p class="page-subtitle">Tambah, perbarui harga dan stok, atau hapus produk dari database mart.</p>
          <?php else: ?>
            <h1>Data Pengguna</h1>
            <p class="page-subtitle">Kelola akun Administrator dan Member yang terdaftar di WakiyoMart.</p>
          <?php endif; ?>
        </div>

        <div class="page-header-actions">
          <?php if ($tab !== 'users' && $conn && $hasProdukTable): ?>
            <button type="button" class="btn btn-primary" data-open-modal="addProductModal">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
              </svg>
              <span>Tambah Produk</span>
            </button>
          <?php endif; ?>
        </div>
      </div>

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
            <h2 class="state-title">Database mart belum terhubung</h2>
            <p class="state-desc">
              MySQL mengembalikan pesan: <?= e($db_error) ?>. Jalankan service MySQL dan impor skema awal agar data produk dan pengguna dapat ditampilkan.
            </p>
            <code class="state-code">mysql -u root &lt; database/mart.sql</code>
          </div>
        </section>
      <?php else: ?>

        <?php if ($tab === 'overview'): ?>
          <section class="metrics-grid animate-enter" aria-label="Ringkasan data toko">
            <div class="metric-card metric-card--primary">
              <span class="metric-label">Total Produk Terdaftar</span>
              <span class="metric-value tabular-nums"><?= $hasProdukTable ? e(count($products)) : 'Belum tersedia' ?></span>
              <span class="metric-note tabular-nums">
                <?= $hasProdukTable ? e($totalUnits) . ' total unit stok aktif' : 'Tabel produk belum dibuat di database mart' ?>
              </span>
            </div>

            <div class="metric-card">
              <span class="metric-label">Perlu Restok</span>
              <span class="metric-value tabular-nums"><?= $hasProdukTable ? e($lowStockCount + $outOfStockCount) : '0' ?></span>
              <span class="metric-note tabular-nums">
                <?= e($outOfStockCount) ?> habis, <?= e($lowStockCount) ?> stok menipis (&le; 10)
              </span>
            </div>

            <div class="metric-card">
              <span class="metric-label">Pengguna Terdaftar</span>
              <span class="metric-value tabular-nums"><?= $hasUserTable ? e(count($users)) : '0' ?></span>
              <span class="metric-note tabular-nums">
                <?= e($totalMembers) ?> member, <?= e($totalAdmins) ?> administrator
              </span>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'overview' || $tab === 'produk'): ?>
          <section class="panel animate-enter" aria-labelledby="produkSectionTitle">
            <div class="panel-header">
              <div>
                <h2 class="panel-title" id="produkSectionTitle">Daftar Produk</h2>
                <p class="panel-subtitle">Menampilkan data langsung dari tabel <code>produk</code> di database <code>mart</code>.</p>
              </div>
              <?php if ($hasProdukTable && count($products) > 0): ?>
                <div class="toolbar">
                  <label class="sr-only" for="productSearch">Cari produk</label>
                  <input id="productSearch" type="search" class="input" placeholder="Cari kode atau nama produk...">
                  <label class="sr-only" for="productFilter">Filter status stok</label>
                  <select id="productFilter" class="select">
                    <option value="">Semua status</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="menipis">Stok menipis</option>
                    <option value="habis">Habis</option>
                  </select>
                </div>
              <?php endif; ?>
            </div>

            <?php if (!$hasProdukTable): ?>
              <div class="state-box state-box--error">
                <div class="state-icon" aria-hidden="true">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                  </svg>
                </div>
                <h3 class="state-title">Tabel produk belum ada</h3>
                <p class="state-desc">Impor berkas <code>database/mart.sql</code> ke database <code>mart</code> untuk mengaktifkan manajemen produk.</p>
                <code class="state-code">mysql -u root mart &lt; database/mart.sql</code>
              </div>
            <?php elseif (count($products) === 0): ?>
              <div class="state-box">
                <div class="state-icon" aria-hidden="true">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                  </svg>
                </div>
                <h3 class="state-title">Belum ada produk di inventaris</h3>
                <p class="state-desc">Tambahkan produk pertama agar tampil di dashboard admin dan katalog member.</p>
                <button type="button" class="btn btn-primary" data-open-modal="addProductModal">Tambah Produk Pertama</button>
              </div>
            <?php else: ?>
              <div class="table-scroll">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Produk</th>
                      <th>Kategori</th>
                      <th class="col-num">Harga</th>
                      <th class="col-num">Stok</th>
                      <th>Status</th>
                      <th class="col-num">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($products as $p): ?>
                      <?php
                        $stokInt = (int) $p['stok'];
                        if ($stokInt <= 0) {
                            $statusKey = 'habis';
                            $statusLabel = 'Habis';
                            $badgeClass = 'badge--danger';
                        } elseif ($stokInt <= 10) {
                            $statusKey = 'menipis';
                            $statusLabel = 'Menipis';
                            $badgeClass = 'badge--warning';
                        } else {
                            $statusKey = 'tersedia';
                            $statusLabel = 'Tersedia';
                            $badgeClass = 'badge--success';
                        }
                        $searchBlob = $p['kode_produk'] . ' ' . $p['nama_produk'] . ' ' . $p['kategori'];
                      ?>
                      <tr data-product-row data-search="<?= e($searchBlob) ?>" data-filter="<?= e($statusKey) ?>">
                        <td>
                          <strong><?= e($p['nama_produk']) ?></strong>
                          <div class="product-code"><?= e($p['kode_produk']) ?></div>
                        </td>
                        <td><span class="badge badge--neutral"><?= e($p['kategori']) ?></span></td>
                        <td class="col-num"><?= e(format_rupiah((int) $p['harga'])) ?></td>
                        <td class="col-num"><?= e($stokInt) ?> <?= e($p['satuan']) ?></td>
                        <td><span class="badge <?= e($badgeClass) ?>"><?= e($statusLabel) ?></span></td>
                        <td>
                          <div class="row-actions">
                            <button
                              type="button"
                              class="btn btn-secondary btn-sm"
                              data-open-modal="editProductModal"
                              data-id="<?= e($p['id']) ?>"
                              data-kode="<?= e($p['kode_produk']) ?>"
                              data-nama="<?= e($p['nama_produk']) ?>"
                              data-kategori="<?= e($p['kategori']) ?>"
                              data-harga="<?= e($p['harga']) ?>"
                              data-stok="<?= e($p['stok']) ?>"
                              data-satuan="<?= e($p['satuan']) ?>"
                            >
                              Ubah
                            </button>
                            <button
                              type="button"
                              class="btn btn-ghost-danger btn-sm"
                              data-open-modal="deleteConfirmModal"
                              data-delete-action="delete_product"
                              data-delete-id="<?= e($p['id']) ?>"
                              data-delete-label="produk <?= e($p['nama_produk']) ?>"
                            >
                              Hapus
                            </button>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <div class="state-box" id="productSearchEmpty" hidden>
                <h3 class="state-title">Tidak ada produk yang cocok</h3>
                <p class="state-desc">Coba ubah kata kunci pencarian atau pilih status stok lainnya.</p>
              </div>
            <?php endif; ?>
          </section>
        <?php endif; ?>

        <?php if ($tab === 'users'): ?>
          <section class="panel animate-enter" aria-labelledby="usersSectionTitle">
            <div class="panel-header">
              <div>
                <h2 class="panel-title" id="usersSectionTitle">Daftar Pengguna</h2>
                <p class="panel-subtitle">Data akun dari tabel <code>user</code> di database <code>mart</code>.</p>
              </div>
              <?php if ($hasUserTable && count($users) > 0): ?>
                <div class="toolbar">
                  <label class="sr-only" for="userSearch">Cari pengguna</label>
                  <input id="userSearch" type="search" class="input" placeholder="Cari username, email, atau telepon...">
                  <label class="sr-only" for="userRoleFilter">Filter peran</label>
                  <select id="userRoleFilter" class="select">
                    <option value="">Semua peran</option>
                    <option value="administrator">Administrator</option>
                    <option value="member">Member</option>
                  </select>
                </div>
              <?php endif; ?>
            </div>

            <?php if (!$hasUserTable): ?>
              <div class="state-box state-box--error">
                <h3 class="state-title">Tabel user belum ditemukan</h3>
                <p class="state-desc">Impor <code>database/mart.sql</code> untuk membuat tabel pengguna.</p>
              </div>
            <?php elseif (count($users) === 0): ?>
              <div class="state-box">
                <h3 class="state-title">Belum ada pengguna terdaftar</h3>
                <p class="state-desc">Pengguna yang mendaftar melalui halaman registrasi akan muncul di sini.</p>
              </div>
            <?php else: ?>
              <div class="table-scroll">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Username</th>
                      <th>Email</th>
                      <th>Telepon</th>
                      <th>Peran</th>
                      <th class="col-num">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($users as $u): ?>
                      <?php
                        $uName = (string) $u['username'];
                        $uRole = (string) ($u['role'] ?? 'Member');
                        $isSelf = $uName === current_username();
                        $roleBadgeClass = $uRole === 'Administrator' ? 'badge--info' : 'badge--success';
                      ?>
                      <tr data-user-row data-search="<?= e($uName . ' ' . $u['email'] . ' ' . $u['phone']) ?>" data-filter="<?= e(strtolower($uRole)) ?>">
                        <td>
                          <strong><?= e($uName) ?></strong>
                          <?php if ($isSelf): ?>
                            <span class="badge badge--neutral" style="margin-left:0.35rem;">Akun Anda</span>
                          <?php endif; ?>
                        </td>
                        <td><?= e($u['email']) ?></td>
                        <td class="tabular-nums"><?= e($u['phone']) ?></td>
                        <td><span class="badge <?= e($roleBadgeClass) ?>"><?= e($uRole) ?></span></td>
                        <td>
                          <div class="row-actions">
                            <?php if (!$isSelf && $userHasRole): ?>
                              <form method="POST" action="<?= e(app_url('/Admin/index.php?tab=users')) ?>" style="display:inline-flex;gap:0.4rem;">
                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                <input type="hidden" name="action" value="update_user_role">
                                <input type="hidden" name="return_tab" value="users">
                                <input type="hidden" name="target_username" value="<?= e($uName) ?>">
                                <input type="hidden" name="role" value="<?= $uRole === 'Administrator' ? 'Member' : 'Administrator' ?>">
                                <button type="submit" class="btn btn-secondary btn-sm">
                                  <?= $uRole === 'Administrator' ? 'Jadikan Member' : 'Jadikan Admin' ?>
                                </button>
                              </form>
                              <button
                                type="button"
                                class="btn btn-ghost-danger btn-sm"
                                data-open-modal="deleteConfirmModal"
                                data-delete-action="delete_user"
                                data-delete-id="<?= e($uName) ?>"
                                data-delete-label="pengguna <?= e($uName) ?>"
                              >
                                Hapus
                              </button>
                            <?php else: ?>
                              <span class="field-hint">Sedang aktif</span>
                            <?php endif; ?>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <div class="state-box" id="userSearchEmpty" hidden>
                <h3 class="state-title">Tidak ada pengguna yang cocok</h3>
                <p class="state-desc">Coba kata kunci atau filter peran lainnya.</p>
              </div>
            <?php endif; ?>
          </section>
        <?php endif; ?>

      <?php endif; ?>
    </main>

    <!-- Modal: Tambah Produk -->
    <div class="modal-backdrop" id="addProductModal" role="dialog" aria-modal="true" aria-labelledby="addProductTitle" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-header">
          <h2 id="addProductTitle" class="panel-title">Tambah Produk Baru</h2>
          <button type="button" class="modal-close" data-close-modal aria-label="Tutup dialog">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 6 6 18M6 6l12 12"/>
            </svg>
          </button>
        </div>
        <form method="POST" action="<?= e(app_url('/Admin/index.php' . ($tab !== 'overview' ? '?tab=' . $tab : ''))) ?>">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="action" value="create_product">
          <input type="hidden" name="return_tab" value="<?= e($tab) ?>">
          <div class="modal-body form-stack">
            <div class="form-grid-2">
              <div class="field">
                <label for="add_kode">Kode Produk</label>
                <input id="add_kode" name="kode_produk" type="text" class="input" placeholder="WM-001" required>
              </div>
              <div class="field">
                <label for="add_kategori">Kategori</label>
                <select id="add_kategori" name="kategori" class="select">
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="field">
              <label for="add_nama">Nama Produk</label>
              <input id="add_nama" name="nama_produk" type="text" class="input" placeholder="Contoh: Beras Ramos 5 kg" required>
            </div>
            <div class="form-grid-2">
              <div class="field">
                <label for="add_harga">Harga (Rupiah)</label>
                <input id="add_harga" name="harga" type="number" min="0" step="100" class="input tabular-nums" placeholder="0" required>
              </div>
              <div class="field">
                <label for="add_stok">Stok Awal</label>
                <input id="add_stok" name="stok" type="number" min="0" class="input tabular-nums" placeholder="0" required>
              </div>
            </div>
            <div class="field">
              <label for="add_satuan">Satuan</label>
              <input id="add_satuan" name="satuan" type="text" class="input" value="pcs" placeholder="pcs / kg / liter / pack" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal>Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal: Edit Produk -->
    <div class="modal-backdrop" id="editProductModal" role="dialog" aria-modal="true" aria-labelledby="editProductTitle" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-header">
          <h2 id="editProductTitle" class="panel-title">Ubah Data Produk</h2>
          <button type="button" class="modal-close" data-close-modal aria-label="Tutup dialog">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 6 6 18M6 6l12 12"/>
            </svg>
          </button>
        </div>
        <form method="POST" action="<?= e(app_url('/Admin/index.php' . ($tab !== 'overview' ? '?tab=' . $tab : ''))) ?>">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="action" value="update_product">
          <input type="hidden" name="return_tab" value="<?= e($tab) ?>">
          <input type="hidden" name="id" id="edit_id">
          <div class="modal-body form-stack">
            <div class="form-grid-2">
              <div class="field">
                <label for="edit_kode">Kode Produk</label>
                <input id="edit_kode" name="kode_produk" type="text" class="input" required>
              </div>
              <div class="field">
                <label for="edit_kategori">Kategori</label>
                <select id="edit_kategori" name="kategori" class="select">
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="field">
              <label for="edit_nama">Nama Produk</label>
              <input id="edit_nama" name="nama_produk" type="text" class="input" required>
            </div>
            <div class="form-grid-2">
              <div class="field">
                <label for="edit_harga">Harga (Rupiah)</label>
                <input id="edit_harga" name="harga" type="number" min="0" step="100" class="input tabular-nums" required>
              </div>
              <div class="field">
                <label for="edit_stok">Stok</label>
                <input id="edit_stok" name="stok" type="number" min="0" class="input tabular-nums" required>
              </div>
            </div>
            <div class="field">
              <label for="edit_satuan">Satuan</label>
              <input id="edit_satuan" name="satuan" type="text" class="input" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal>Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal: Konfirmasi Hapus -->
    <div class="modal-backdrop" id="deleteConfirmModal" role="dialog" aria-modal="true" aria-labelledby="deleteConfirmTitle" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-header">
          <h2 id="deleteConfirmTitle" class="panel-title">Konfirmasi Penghapusan</h2>
          <button type="button" class="modal-close" data-close-modal aria-label="Tutup dialog">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 6 6 18M6 6l12 12"/>
            </svg>
          </button>
        </div>
        <form method="POST" action="<?= e(app_url('/Admin/index.php' . ($tab !== 'overview' ? '?tab=' . $tab : ''))) ?>">
          <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
          <input type="hidden" name="action" id="delete_action_input">
          <input type="hidden" name="return_tab" value="<?= e($tab) ?>">
          <input type="hidden" name="id" id="delete_id_input">
          <div class="modal-body">
            <p>Anda yakin ingin menghapus <strong id="delete_item_label">data ini</strong>? Tindakan ini tidak dapat dibatalkan.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal>Batal</button>
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
          </div>
        </form>
      </div>
    </div>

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
