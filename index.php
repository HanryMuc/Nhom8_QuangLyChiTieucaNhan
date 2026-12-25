<?php
require_once __DIR__ . '/core/bootstrap.php';

if (!is_logged_in()) {
    redirect('auth/login.php');
}
(new DashboardController())->index();
