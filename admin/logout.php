<?php
require_once __DIR__ . '/../includes/functions.php';
unset($_SESSION['admin_auth'], $_SESSION['admin_login']);
set_flash('Вы вышли из админ-панели.');
header('Location: login.php');
exit;
