<?php
require_once __DIR__ . '/includes/functions.php';
unset($_SESSION['user_id'], $_SESSION['user_login'], $_SESSION['user_name']);
set_flash('Вы вышли из аккаунта.');
header('Location: index.php');
exit;
