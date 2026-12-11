<?php
declare(strict_types=1);
/**
 * Shared HTML document head.
 * Expects $pageTitle (string) and optional $bodyClass (string).
 */
$docTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' | WakiyoMart'
    : 'WakiyoMart';
$bodyClassAttr = isset($bodyClass) && $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($docTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(app_url('/assets/css/style.css')) ?>">
</head>
<body<?= $bodyClassAttr ?>>
  <a class="skip-link" href="#mainContent">Lewati ke konten utama</a>
