<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (is_logged_in()) {
    if (current_role() === 'Administrator') {
        redirect_to('/Admin/index.php');
    }
    redirect_to('/Member/index.php');
}

$pageTitle = 'Masuk ke WakiyoMart';
$flash = get_flash();
require dirname(__DIR__) . '/components/header.php';
?>
<div class="auth-page">
  <?php require dirname(__DIR__) . '/components/auth_brand.php'; ?>

  <main class="auth-form-panel" id="mainContent">
    <div class="auth-card animate-enter">
      <div class="auth-card-header">
        <h2>Masuk ke Akun Anda</h2>
        <p>Masukkan username dan password terdaftar untuk melanjutkan.</p>
      </div>

      <?php require dirname(__DIR__) . '/components/flash.php'; ?>

      <form action="<?= e(app_url('/Login/loginCheck.php')) ?>" method="POST" class="form-stack">
        <div class="field">
          <label for="login_username">Username</label>
          <input
            id="login_username"
            type="text"
            name="username"
            class="input"
            placeholder="Masukkan username"
            autocomplete="username"
            required
          >
        </div>

        <div class="field">
          <label for="login_password">Password</label>
          <div class="input-password-wrap">
            <input
              id="login_password"
              type="password"
              name="password"
              class="input"
              placeholder="Masukkan password"
              autocomplete="current-password"
              required
            >
            <button
              type="button"
              class="password-toggle"
              data-toggle-password="login_password"
              aria-pressed="false"
              aria-label="Tampilkan password"
            >
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" name="submit" value="1" class="btn btn-primary btn-block">
          Masuk ke Dashboard
        </button>
      </form>

      <div class="auth-switch">
        <span>Belum memiliki akun?</span>
        <a href="<?= e(app_url('/Login/registerScreen.php')) ?>">Daftar akun baru</a>
      </div>
    </div>
  </main>
</div>
<?php
$withAppFooter = false;
require dirname(__DIR__) . '/components/footer.php';
