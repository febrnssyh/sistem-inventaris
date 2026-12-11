<?php
declare(strict_types=1);
/**
 * Shared top navigation bar inside the app shell.
 * Expects $topbarTitle (string).
 */
$topbarTitle = $topbarTitle ?? 'WakiyoMart';
$todayFormatted = format_indonesian_date();
$roleBadge = current_role() === 'Administrator' ? 'Admin Panel' : 'Akun Member';
?>
<header class="topbar">
  <div class="topbar-left">
    <button
      type="button"
      class="menu-trigger"
      id="openMenuBtn"
      aria-expanded="false"
      aria-controls="appSidebar"
    >
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="3" y1="6" x2="21" y2="6"/>
        <line x1="3" y1="12" x2="21" y2="12"/>
        <line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
      <span>Menu</span>
    </button>
    <div class="topbar-meta">
      <div class="topbar-title"><?= e($topbarTitle) ?></div>
      <div class="topbar-date"><?= e($todayFormatted) ?></div>
    </div>
  </div>
  <div class="topbar-right">
    <span class="topbar-role-chip"><?= e($roleBadge) ?></span>
  </div>
</header>
