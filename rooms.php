<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'Помещения — Банкетам.Нет';
require_once __DIR__ . '/includes/header.php';
$rooms = $pdo->query('SELECT * FROM rooms ORDER BY id')->fetchAll();
?>
<section class="page-head">
    <div class="container">
        <p class="eyebrow">Каталог помещений</p>
        <h1>Выберите площадку для банкета</h1>
        <p>В системе доступны четыре типа помещений: зал, ресторан, летняя веранда и закрытая веранда.</p>
    </div>
</section>
<section class="section">
    <div class="container cards-grid large-cards">
        <?php foreach ($rooms as $room) { ?>
            <article class="room-card">
                <img src="assets/images/<?php echo h($room['image']); ?>" alt="<?php echo h($room['name']); ?>">
                <div class="room-body">
                    <h2><?php echo h($room['name']); ?></h2>
                    <p><?php echo h($room['description']); ?></p>
                    <div class="room-meta">
                        <span>Вместимость: <?php echo h($room['capacity']); ?> гостей</span>
                        <span>Стоимость: <?php echo number_format((float)$room['price'], 0, ',', ' '); ?> ₽</span>
                    </div>
                    <a class="btn btn-primary" href="booking.php?room_id=<?php echo (int)$room['id']; ?>">Оформить заявку</a>
                </div>
            </article>
        <?php } ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
