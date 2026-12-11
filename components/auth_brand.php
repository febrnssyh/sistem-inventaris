<?php
declare(strict_types=1);
/**
 * Shared left branding panel for split-screen authentication pages.
 */
?>
<section class="auth-brand-panel" aria-label="Tentang WakiyoMart">
  <div class="auth-brand-top">
    <a class="brand-lockup" href="<?= e(app_url('/index.php')) ?>">
      <span class="brand-mark" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 7h18l-1.5 12a2 2 0 0 1-2 1.8H6.5a2 2 0 0 1-2-1.8L3 7Z"/>
          <path d="M8 7V5a4 4 0 0 1 8 0v2"/>
        </svg>
      </span>
      <span>WakiyoMart</span>
    </a>
  </div>

  <div class="auth-brand-body">
    <h1>Kelola inventaris toko dan katalog member dalam satu tempat.</h1>
    <p>
      Portal terpadu WakiyoMart memisahkan ruang kerja admin untuk pengelolaan stok dan akun
      dari portal member untuk melihat ketersediaan barang serta menyusun daftar belanja.
    </p>

    <ul class="auth-role-list">
      <li class="auth-role-item">
        <span class="auth-role-icon" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
            <path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>
          </svg>
        </span>
        <div>
          <div class="auth-role-title">Dashboard Administrator</div>
          <div class="auth-role-desc">Pantau status stok produk, perbarui harga, dan kelola akun pengguna dari database mart.</div>
        </div>
      </li>
      <li class="auth-role-item">
        <span class="auth-role-icon" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="8" cy="21" r="1"/>
            <circle cx="19" cy="21" r="1"/>
            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
          </svg>
        </span>
        <div>
          <div class="auth-role-title">Portal Member</div>
          <div class="auth-role-desc">Cari produk berdasarkan kategori, cek ketersediaan stok, dan hitung estimasi belanja.</div>
        </div>
      </li>
    </ul>
  </div>

  <div class="auth-brand-footer">
    WakiyoMart &copy; <?= date('Y') ?>. Masuk sesuai peran akun yang terdaftar.
  </div>
</section>
