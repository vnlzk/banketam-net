<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors = array();
$values = array(
    'login' => '',
    'full_name' => '',
    'phone' => '',
    'email' => ''
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['login'] = trim(isset($_POST['login']) ? $_POST['login'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $values['full_name'] = trim(isset($_POST['full_name']) ? $_POST['full_name'] : '');
    $values['phone'] = trim(isset($_POST['phone']) ? $_POST['phone'] : '');
    $values['email'] = trim(isset($_POST['email']) ? $_POST['email'] : '');

    if (!validate_login($values['login'])) {
        $errors['login'] = 'Логин должен содержать только латинские буквы и цифры, минимум 6 символов.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE login = ? LIMIT 1');
        $stmt->execute(array($values['login']));
        if ($stmt->fetch()) {
            $errors['login'] = 'Такой логин уже занят.';
        }
    }

    if (strlen($password) < 8) {
        $errors['password'] = 'Пароль должен быть не короче 8 символов.';
    }

    if ($values['full_name'] === '') {
        $errors['full_name'] = 'Введите ФИО.';
    }

    if ($values['phone'] === '') {
        $errors['phone'] = 'Введите контактный телефон.';
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный e-mail.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO users (login, password_hash, full_name, phone, email) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute(array(
            $values['login'],
            password_hash($password, PASSWORD_DEFAULT),
            $values['full_name'],
            $values['phone'],
            $values['email']
        ));
        set_flash('Регистрация выполнена. Теперь войдите в систему.');
        header('Location: login.php');
        exit;
    }
}

$pageTitle = 'Регистрация — Банкетам.Нет';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-section">
    <div class="auth-card">
        <p class="eyebrow">Новый пользователь</p>
        <h1>Регистрация</h1>
        <form method="post" class="form" novalidate>
            <label>Логин
                <input type="text" name="login" value="<?php echo h($values['login']); ?>" placeholder="latin123" required>
                <?php if (isset($errors['login'])) { ?><span class="field-error"><?php echo h($errors['login']); ?></span><?php } ?>
            </label>
            <label>Пароль
                <input type="password" name="password" placeholder="минимум 8 символов" required>
                <?php if (isset($errors['password'])) { ?><span class="field-error"><?php echo h($errors['password']); ?></span><?php } ?>
            </label>
            <label>ФИО
                <input type="text" name="full_name" value="<?php echo h($values['full_name']); ?>" required>
                <?php if (isset($errors['full_name'])) { ?><span class="field-error"><?php echo h($errors['full_name']); ?></span><?php } ?>
            </label>
            <label>Телефон
                <input type="tel" name="phone" value="<?php echo h($values['phone']); ?>" required>
                <?php if (isset($errors['phone'])) { ?><span class="field-error"><?php echo h($errors['phone']); ?></span><?php } ?>
            </label>
            <label>E-mail
                <input type="email" name="email" value="<?php echo h($values['email']); ?>" required>
                <?php if (isset($errors['email'])) { ?><span class="field-error"><?php echo h($errors['email']); ?></span><?php } ?>
            </label>
            <button class="btn btn-primary full" type="submit">Зарегистрироваться</button>
        </form>
        <p class="auth-link">Уже зарегистрированы? <a href="login.php">Войти</a></p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
