<?php
declare(strict_types=1);
/**
 * Renders a dismissible flash notification if present.
 */
$flash = $flash ?? get_flash();
if (!$flash) {
    return;
}
$type = in_array($flash['type'] ?? '', ['success', 'error', 'warning', 'info'], true)
    ? $flash['type']
    : 'info';
$roleAttr = $type === 'error' ? 'alert' : 'status';
?>
<div class="alert alert--<?= e($type) ?> animate-enter" role="<?= e($roleAttr) ?>">
  <div class="alert-body">
    <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <?php if ($type === 'success'): ?>
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
        <polyline points="22 4 12 14.01 9 11.01"/>
      <?php elseif ($type === 'error'): ?>
        <circle cx="12" cy="12" r="10"/>
        <line x1="15" y1="9" x2="9" y2="15"/>
        <line x1="9" y1="9" x2="15" y2="15"/>
      <?php else: ?>
        <circle cx="12" cy="12" r="10"/>
        <line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      <?php endif; ?>
    </svg>
    <span><?= e($flash['message'] ?? '') ?></span>
  </div>
  <button type="button" class="alert-dismiss" data-dismiss-alert aria-label="Tutup notifikasi">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M18 6 6 18M6 6l12 12"/>
    </svg>
  </button>
</div>
