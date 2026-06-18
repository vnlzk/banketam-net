<?php
$isAdminPage = true;
require_once __DIR__ . '/../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim(isset($_POST['login']) ? $_POST['login'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($login === 'Admin26' && $password === 'Demo20') {
        $_SESSION['admin_auth'] = true;
        $_SESSION['admin_login'] = 'Admin26';
        set_flash('Вход в панель администратора выполнен.');
        header('Location: index.php');
        exit;
    }
    $error = 'Неверный логин или пароль администратора.';
}

$pageTitle = 'Админ-вход — Банкетам.Нет';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-section">
    <div class="auth-card">
        <p class="eyebrow">Панель администратора</p>
        <h1>Вход</h1>
        <?php if ($error) { ?><div class="alert error"><?php echo h($error); ?></div><?php } ?>
        <form method="post" class="form">
            <label>Логин администратора
                <input type="text" name="login" required>
            </label>
            <label>Пароль
                <input type="password" name="password" required>
            </label>
            <button class="btn btn-primary full" type="submit">Войти</button>
        </form>
        <p class="auth-link">Данные по заданию: Admin26 / Demo20</p>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
