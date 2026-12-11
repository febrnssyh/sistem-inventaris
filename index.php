<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    if (current_role() === 'Administrator') {
        redirect_to('/Admin/index.php');
    }
    redirect_to('/Member/index.php');
}

require __DIR__ . '/Login/loginScreen.php';
