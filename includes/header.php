<?php
require_once __DIR__ . '/functions.php';
$basePath = isset($isAdminPage) && $isAdminPage ? '../' : '';
if (!isset($pageTitle)) {
    $pageTitle = 'Банкетам.Нет';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?php echo $basePath; ?>index.php">
            <span class="logo-mark">BN</span>
            <span>Банкетам.Нет</span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Открыть меню">☰</button>
        <nav class="nav">
            <a href="<?php echo $basePath; ?>index.php">Главная</a>
            <a href="<?php echo $basePath; ?>rooms.php">Помещения</a>
            <?php if (is_user_logged_in()) { ?>
                <a href="<?php echo $basePath; ?>booking.php">Заявка</a>
                <a href="<?php echo $basePath; ?>dashboard.php">Кабинет</a>
                <a href="<?php echo $basePath; ?>logout.php">Выход</a>
            <?php } else { ?>
                <a href="<?php echo $basePath; ?>login.php">Вход</a>
                <a class="btn-nav" href="<?php echo $basePath; ?>register.php">Регистрация</a>
            <?php } ?>
            <a href="<?php echo $basePath; ?>admin/login.php">Админ</a>
        </nav>
    </div>
</header>
<main>
<?php $flash = get_flash(); ?>
<?php if ($flash) { ?>
    <div class="toast" data-toast><?php echo h($flash); ?></div>
<?php } ?>
