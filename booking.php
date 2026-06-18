<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_user();

$rooms = $pdo->query('SELECT * FROM rooms ORDER BY id')->fetchAll();
$errors = array();
$selectedRoom = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;
$values = array(
    'room_id' => $selectedRoom,
    'banquet_date' => '',
    'payment_method' => 'cash'
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['room_id'] = (int)(isset($_POST['room_id']) ? $_POST['room_id'] : 0);
    $values['banquet_date'] = trim(isset($_POST['banquet_date']) ? $_POST['banquet_date'] : '');
    $values['payment_method'] = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'cash';

    $roomExists = false;
    foreach ($rooms as $room) {
        if ((int)$room['id'] === (int)$values['room_id']) {
            $roomExists = true;
            break;
        }
    }

    if (!$roomExists) {
        $errors['room_id'] = 'Выберите помещение из списка.';
    }

    if (!validate_date_ru($values['banquet_date'])) {
        $errors['banquet_date'] = 'Введите дату в формате ДД.ММ.ГГГГ.';
    }

    if ($values['payment_method'] !== 'cash' && $values['payment_method'] !== 'card') {
        $errors['payment_method'] = 'Выберите корректный способ оплаты.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO reservations (user_id, room_id, banquet_date, payment_method, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute(array(
            $_SESSION['user_id'],
            $values['room_id'],
            date_ru_to_sql($values['banquet_date']),
            $values['payment_method'],
            'new'
        ));
        set_flash('Заявка отправлена на согласование администратору.');
        header('Location: dashboard.php');
        exit;
    }
}

$pageTitle = 'Оформление заявки — Банкетам.Нет';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <p class="eyebrow">Бронирование</p>
        <h1>Оформление заявки</h1>
        <p>Выберите помещение, укажите дату начала банкета и способ оплаты. После отправки заявка получит статус «Новая».</p>
    </div>
</section>
<section class="section">
    <div class="container form-layout">
        <form method="post" class="form panel-form">
            <label>Помещение
                <select name="room_id" required>
                    <option value="">Выберите вариант</option>
                    <?php foreach ($rooms as $room) { ?>
                        <option value="<?php echo (int)$room['id']; ?>" <?php echo (int)$values['room_id'] === (int)$room['id'] ? 'selected' : ''; ?>>
                            <?php echo h($room['name']); ?> — до <?php echo h($room['capacity']); ?> гостей
                        </option>
                    <?php } ?>
                </select>
                <?php if (isset($errors['room_id'])) { ?><span class="field-error"><?php echo h($errors['room_id']); ?></span><?php } ?>
            </label>
            <label>Дата начала банкета
                <input type="text" name="banquet_date" value="<?php echo h($values['banquet_date']); ?>" placeholder="ДД.ММ.ГГГГ" required>
                <?php if (isset($errors['banquet_date'])) { ?><span class="field-error"><?php echo h($errors['banquet_date']); ?></span><?php } ?>
            </label>
            <label>Способ оплаты
                <select name="payment_method" required>
                    <option value="cash" <?php echo $values['payment_method'] === 'cash' ? 'selected' : ''; ?>>Наличные</option>
                    <option value="card" <?php echo $values['payment_method'] === 'card' ? 'selected' : ''; ?>>Банковская карта</option>
                </select>
                <?php if (isset($errors['payment_method'])) { ?><span class="field-error"><?php echo h($errors['payment_method']); ?></span><?php } ?>
            </label>
            <button class="btn btn-primary" type="submit">Отправить заявку</button>
        </form>
        <aside class="info-panel">
            <h2>Как работает бронирование</h2>
            <ol>
                <li>Пользователь выбирает помещение.</li>
                <li>Заявка сохраняется в базе данных.</li>
                <li>Администратор меняет статус на «Банкет назначен» или «Банкет завершен».</li>
                <li>После изменения статуса пользователь может оставить отзыв.</li>
            </ol>
        </aside>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
