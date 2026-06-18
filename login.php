<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim(isset($_POST['login']) ? $_POST['login'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE login = ? LIMIT 1');
    $stmt->execute(array($login));
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $error = 'Неверный логин или пароль. Проверьте данные и попробуйте снова.';
    } else {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_name'] = $user['full_name'];
        set_flash('Вы успешно вошли в личный кабинет.');
        header('Location: dashboard.php');
        exit;
    }
}

$pageTitle = 'Вход — Банкетам.Нет';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-section">
    <div class="auth-card">
        <p class="eyebrow">Авторизация</p>
        <h1>Вход в систему</h1>
        <?php if ($error) { ?><div class="alert error"><?php echo h($error); ?></div><?php } ?>
        <form method="post" class="form">
            <label>Логин
                <input type="text" name="login" value="<?php echo h($login); ?>" required>
            </label>
            <label>Пароль
                <input type="password" name="password" required>
            </label>
            <button class="btn btn-primary full" type="submit">Войти</button>
        </form>
        <p class="auth-link">Еще не зарегистрированы? <a href="register.php">Регистрация</a></p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
