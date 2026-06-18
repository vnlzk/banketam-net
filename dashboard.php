<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_user();

$reviewError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_review') {
    $reservationId = (int)(isset($_POST['reservation_id']) ? $_POST['reservation_id'] : 0);
    $rating = (int)(isset($_POST['rating']) ? $_POST['rating'] : 0);
    $text = trim(isset($_POST['text']) ? $_POST['text'] : '');

    $stmt = $pdo->prepare('SELECT id, status FROM reservations WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->execute(array($reservationId, $_SESSION['user_id']));
    $reservation = $stmt->fetch();

    if (!$reservation) {
        $reviewError = 'Заявка не найдена.';
    } elseif ($reservation['status'] === 'new') {
        $reviewError = 'Отзыв можно оставить только после изменения статуса заявки администратором.';
    } elseif ($rating < 1 || $rating > 5) {
        $reviewError = 'Выберите оценку от 1 до 5.';
    } elseif ($text === '') {
        $reviewError = 'Введите текст отзыва.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO reviews (user_id, reservation_id, rating, text) VALUES (?, ?, ?, ?)');
            $stmt->execute(array($_SESSION['user_id'], $reservationId, $rating, $text));
            set_flash('Отзыв успешно добавлен.');
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $e) {
            $reviewError = 'Для этой заявки отзыв уже оставлен.';
        }
    }
}

$stmt = $pdo->prepare("SELECT res.*, rm.name AS room_name, rm.image, rev.id AS review_id, rev.rating, rev.text AS review_text
    FROM reservations res
    JOIN rooms rm ON rm.id = res.room_id
    LEFT JOIN reviews rev ON rev.reservation_id = res.id
    WHERE res.user_id = ?
    ORDER BY res.created_at DESC");
$stmt->execute(array($_SESSION['user_id']));
$reservations = $stmt->fetchAll();

$pageTitle = 'Личный кабинет — Банкетам.Нет';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-head compact">
    <div class="container">
        <p class="eyebrow">Личный кабинет</p>
        <h1>Здравствуйте, <?php echo h($_SESSION['user_name']); ?></h1>
        <p>Здесь отображается история заявок и доступна отправка отзывов после обработки заявки администратором.</p>
    </div>
</section>
<div class="container">
    <?php require __DIR__ . '/includes/slider.php'; ?>
</div>
<section class="section">
    <div class="container">
        <div class="section-actions">
            <h2>История заявок</h2>
            <a class="btn btn-primary" href="booking.php">Новая заявка</a>
        </div>
        <?php if ($reviewError) { ?><div class="alert error"><?php echo h($reviewError); ?></div><?php } ?>
        <?php if (!$reservations) { ?>
            <div class="empty-state">У вас пока нет заявок. Оформите первое бронирование.</div>
        <?php } else { ?>
            <div class="request-list">
                <?php foreach ($reservations as $item) { ?>
                    <article class="request-card">
                        <img src="assets/images/<?php echo h($item['image']); ?>" alt="<?php echo h($item['room_name']); ?>">
                        <div class="request-content">
                            <div class="request-top">
                                <h3><?php echo h($item['room_name']); ?></h3>
                                <span class="status-badge <?php echo h(status_class($item['status'])); ?>"><?php echo h(status_label($item['status'])); ?></span>
                            </div>
                            <p>Дата банкета: <strong><?php echo h(date_sql_to_ru($item['banquet_date'])); ?></strong></p>
                            <p>Оплата: <?php echo h(payment_label($item['payment_method'])); ?></p>
                            <?php if ($item['review_id']) { ?>
                                <div class="review-mini">
                                    <strong>Ваш отзыв: <?php echo str_repeat('★', (int)$item['rating']); ?></strong>
                                    <p><?php echo h($item['review_text']); ?></p>
                                </div>
                            <?php } elseif ($item['status'] !== 'new') { ?>
                                <form method="post" class="review-form">
                                    <input type="hidden" name="action" value="add_review">
                                    <input type="hidden" name="reservation_id" value="<?php echo (int)$item['id']; ?>">
                                    <select name="rating" required>
                                        <option value="">Оценка</option>
                                        <option value="5">5</option>
                                        <option value="4">4</option>
                                        <option value="3">3</option>
                                        <option value="2">2</option>
                                        <option value="1">1</option>
                                    </select>
                                    <input type="text" name="text" placeholder="Ваш отзыв" required>
                                    <button class="btn btn-small" type="submit">Оставить отзыв</button>
                                </form>
                            <?php } else { ?>
                                <p class="hint">Отзыв станет доступен после изменения статуса заявки администратором.</p>
                            <?php } ?>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
