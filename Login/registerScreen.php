<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (is_logged_in()) {
    if (current_role() === 'Administrator') {
        redirect_to('/Admin/index.php');
    }
    redirect_to('/Member/index.php');
}

$pageTitle = 'Daftar Akun Member';
$flash = get_flash();
require dirname(__DIR__) . '/components/header.php';
?>
<div class="auth-page">
  <?php require dirname(__DIR__) . '/components/auth_brand.php'; ?>

  <main class="auth-form-panel" id="mainContent">
    <div class="auth-card animate-enter">
      <div class="auth-card-header">
        <h2>Buat Akun Member</h2>
        <p>Lengkapi data berikut untuk mengakses katalog dan daftar belanja WakiyoMart.</p>
      </div>

      <?php require dirname(__DIR__) . '/components/flash.php'; ?>

      <form action="<?= e(app_url('/Login/dataInput.php')) ?>" method="POST" class="form-stack">
        <div class="field">
          <label for="reg_username">Username</label>
          <input
            id="reg_username"
            type="text"
            name="username"
            class="input"
            placeholder="Pilih username"
            autocomplete="username"
            required
          >
        </div>

        <div class="field">
          <label for="reg_email">Email</label>
          <input
            id="reg_email"
            type="email"
            name="email"
            class="input"
            placeholder="email@example.com"
            autocomplete="email"
            required
          >
        </div>

        <div class="field">
          <label for="reg_password">Password</label>
          <div class="input-password-wrap">
            <input
              id="reg_password"
              type="password"
              name="password"
              class="input"
              placeholder="Buat password"
              autocomplete="new-password"
              required
            >
            <button
              type="button"
              class="password-toggle"
              data-toggle-password="reg_password"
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

        <div class="field">
          <label for="reg_phone">Nomor Telepon</label>
          <input
            id="reg_phone"
            type="tel"
            name="phone"
            class="input"
            placeholder="08xxxxxxxxxx"
            autocomplete="tel"
            required
          >
        </div>

        <button type="submit" name="submit" value="1" class="btn btn-primary btn-block">
          Daftar Sekarang
        </button>
      </form>

      <div class="auth-switch">
        <span>Sudah memiliki akun?</span>
        <a href="<?= e(app_url('/Login/loginScreen.php')) ?>">Masuk di sini</a>
      </div>
    </div>
  </main>
</div>
<?php
$withAppFooter = false;
require dirname(__DIR__) . '/components/footer.php';
