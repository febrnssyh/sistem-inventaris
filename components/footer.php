<?php
declare(strict_types=1);
/**
 * Shared document footer and deferred script loader.
 * Set $withAppFooter = true inside authenticated app shell pages.
 */
?>
<?php if (!empty($withAppFooter)): ?>
  <footer class="app-footer">
    <span>WakiyoMart &copy; <?= date('Y') ?></span>
    <span>Sistem Manajemen Toko &amp; Portal Member</span>
  </footer>
<?php endif; ?>
<script src="<?= e(app_url('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
