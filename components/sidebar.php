<?php
declare(strict_types=1);
/**
 * Shared application sidebar for Admin and Member workspaces.
 * Expects $activeNav (string) and $sidebarRole ('Administrator' | 'Member').
 */
$sidebarRole = $sidebarRole ?? current_role();
$activeNav = $activeNav ?? '';
$username = current_username();
$roleLabel = current_role() === 'Administrator' ? 'Administrator' : 'Member';
$initials = user_initials($username);
?>
<div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
<aside class="sidebar" id="appSidebar" aria-label="Navigasi utama">
  <div class="sidebar-header">
    <a class="brand-lockup" href="<?= e(app_url($sidebarRole === 'Administrator' ? '/Admin/index.php' : '/Member/index.php')) ?>">
      <span class="brand-mark" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 7h18l-1.5 12a2 2 0 0 1-2 1.8H6.5a2 2 0 0 1-2-1.8L3 7Z"/>
          <path d="M8 7V5a4 4 0 0 1 8 0v2"/>
        </svg>
      </span>
      <span class="brand-text">WakiyoMart</span>
    </a>

    <button
      type="button"
      class="sidebar-collapse-btn"
      id="collapseSidebarBtn"
      aria-expanded="true"
      aria-controls="appSidebar"
      aria-label="Perkecil atau perluas sidebar"
    >
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="4" width="18" height="16" rx="2"/>
        <path d="M9 4v16"/>
      </svg>
    </button>

    <button
      type="button"
      class="sidebar-close-btn"
      id="closeMenuBtn"
      aria-label="Tutup menu navigasi"
    >
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M18 6 6 18M6 6l12 12"/>
      </svg>
    </button>
  </div>

  <nav class="sidebar-nav" aria-label="Menu halaman">
    <?php if ($sidebarRole === 'Administrator'): ?>
      <div>
        <div class="nav-group-label">Operasional Toko</div>
        <ul class="nav-list">
          <li>
            <a class="nav-link<?= $activeNav === 'admin-overview' ? ' is-active' : '' ?>" href="<?= e(app_url('/Admin/index.php')) ?>"<?= $activeNav === 'admin-overview' ? ' aria-current="page"' : '' ?>>
              <svg class="nav-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="9" rx="1"/>
                <rect x="14" y="3" width="7" height="5" rx="1"/>
                <rect x="14" y="12" width="7" height="9" rx="1"/>
                <rect x="3" y="16" width="7" height="5" rx="1"/>
              </svg>
              <span class="nav-link-label">Ringkasan</span>
            </a>
          </li>
          <li>
            <a class="nav-link<?= $activeNav === 'admin-produk' ? ' is-active' : '' ?>" href="<?= e(app_url('/Admin/index.php?tab=produk')) ?>"<?= $activeNav === 'admin-produk' ? ' aria-current="page"' : '' ?>>
              <svg class="nav-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                <path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>
              </svg>
              <span class="nav-link-label">Inventaris Produk</span>
            </a>
          </li>
          <li>
            <a class="nav-link<?= $activeNav === 'admin-users' ? ' is-active' : '' ?>" href="<?= e(app_url('/Admin/index.php?tab=users')) ?>"<?= $activeNav === 'admin-users' ? ' aria-current="page"' : '' ?>>
              <svg class="nav-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
              </svg>
              <span class="nav-link-label">Data Pengguna</span>
            </a>
          </li>
        </ul>
      </div>

      <div>
        <div class="nav-group-label">Tampilan Member</div>
        <ul class="nav-list">
          <li>
            <a class="nav-link<?= $activeNav === 'member-katalog' ? ' is-active' : '' ?>" href="<?= e(app_url('/Member/index.php')) ?>">
              <svg class="nav-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/>
                <path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"/>
              </svg>
              <span class="nav-link-label">Buka Portal Member</span>
            </a>
          </li>
        </ul>
      </div>
    <?php else: ?>
      <div>
        <div class="nav-group-label">Portal Member</div>
        <ul class="nav-list">
          <li>
            <a class="nav-link<?= $activeNav === 'member-katalog' ? ' is-active' : '' ?>" href="<?= e(app_url('/Member/index.php')) ?>"<?= $activeNav === 'member-katalog' ? ' aria-current="page"' : '' ?>>
              <svg class="nav-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/>
                <path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"/>
              </svg>
              <span class="nav-link-label">Katalog Produk</span>
            </a>
          </li>
          <li>
            <a class="nav-link<?= $activeNav === 'member-keranjang' ? ' is-active' : '' ?>" href="<?= e(app_url('/Member/index.php?tab=keranjang')) ?>"<?= $activeNav === 'member-keranjang' ? ' aria-current="page"' : '' ?>>
              <svg class="nav-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
              </svg>
              <span class="nav-link-label">Daftar Belanja</span>
              <span class="nav-link-badge tabular-nums" data-cart-count hidden>0</span>
            </a>
          </li>
          <li>
            <a class="nav-link<?= $activeNav === 'member-profil' ? ' is-active' : '' ?>" href="<?= e(app_url('/Member/index.php?tab=profil')) ?>"<?= $activeNav === 'member-profil' ? ' aria-current="page"' : '' ?>>
              <svg class="nav-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
              <span class="nav-link-label">Profil Akun</span>
            </a>
          </li>
        </ul>
      </div>

      <?php if (current_role() === 'Administrator'): ?>
        <div>
          <div class="nav-group-label">Administrasi</div>
          <ul class="nav-list">
            <li>
              <a class="nav-link" href="<?= e(app_url('/Admin/index.php')) ?>">
                <svg class="nav-link-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                </svg>
                <span class="nav-link-label">Kembali ke Admin</span>
              </a>
            </li>
          </ul>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar-initials" aria-hidden="true"><?= e($initials) ?></div>
      <div class="sidebar-user-meta">
        <div class="sidebar-user-name"><?= e($username) ?></div>
        <div class="sidebar-user-role"><?= e($roleLabel) ?></div>
      </div>
    </div>
    <a class="sidebar-logout" href="<?= e(app_url('/Login/logout.php')) ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
      <span class="sidebar-logout-label">Keluar</span>
    </a>
  </div>
</aside>
