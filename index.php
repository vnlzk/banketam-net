<?php
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'Банкетам.Нет — бронирование помещений';
require_once __DIR__ . '/includes/header.php';

$rooms = $pdo->query('SELECT * FROM rooms ORDER BY id LIMIT 4')->fetchAll();
$reviews = $pdo->query("SELECT r.rating, r.text, r.created_at, u.full_name, rm.name AS room_name
    FROM reviews r
    JOIN users u ON u.id = r.user_id
    JOIN reservations res ON res.id = r.reservation_id
    JOIN rooms rm ON rm.id = res.room_id
    ORDER BY r.created_at DESC LIMIT 3")->fetchAll();
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <p class="eyebrow">Портал бронирования банкетных площадок</p>
            <h1>Подберите зал для важного события</h1>
            <p>Банкетам.Нет помогает выбрать помещение, отправить заявку и отслеживать статус бронирования в личном кабинете.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="booking.php">Оформить заявку</a>
                <a class="btn btn-outline" href="rooms.php">Смотреть помещения</a>
            </div>
            <div class="hero-note">
                <div class="stat-pill"><span>4</span> формата площадок</div>
                <div class="stat-pill"><span>24/7</span> онлайн-заявки</div>
                <div class="stat-pill"><span>до 120</span> гостей</div>
            </div>
        </div>

        <aside class="hero-panel" aria-label="Преимущества сервиса">
            <p class="eyebrow">Для клиентов</p>
            <h2>Бронирование без лишних звонков</h2>
            <p>Выберите подходящую площадку, укажите дату мероприятия и получите статус заявки в личном кабинете.</p>
            <div class="hero-steps">
                <div class="hero-step">
                    <span>01</span>
                    <strong>Выберите помещение</strong>
                    <small>Зал, ресторан, летняя или закрытая веранда.</small>
                </div>
                <div class="hero-step">
                    <span>02</span>
                    <strong>Оформите заявку</strong>
                    <small>Заполните данные, дату, время и способ оплаты.</small>
                </div>
                <div class="hero-step">
                    <span>03</span>
                    <strong>Отслеживайте статус</strong>
                    <small>Все заявки сохраняются в личном кабинете.</small>
                </div>
            </div>
        </aside>
    </div>
</section>

<div class="container">
    <?php require __DIR__ . '/includes/slider.php'; ?>
</div>

<section class="section">
    <div class="container">
        <div class="section-title">
            <p class="eyebrow">Каталог</p>
            <h2>Помещения для банкета</h2>
        </div>
        <div class="cards-grid">
            <?php foreach ($rooms as $room) { ?>
                <article class="room-card">
                    <img src="assets/images/<?php echo h($room['image']); ?>" alt="<?php echo h($room['name']); ?>">
                    <div class="room-body">
                        <h3><?php echo h($room['name']); ?></h3>
                        <p><?php echo h($room['description']); ?></p>
                        <div class="room-meta">
                            <span>до <?php echo h($room['capacity']); ?> гостей</span>
                            <span><?php echo number_format((float)$room['price'], 0, ',', ' '); ?> ₽</span>
                        </div>
                        <a class="btn btn-small" href="booking.php?room_id=<?php echo (int)$room['id']; ?>">Забронировать</a>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>
</section>

<section class="section section-cream">
    <div class="container benefits">
        <div>
            <h2>Сервис для аккуратного планирования</h2>
            <p>Все основные действия собраны в одном интерфейсе: выбор площадки, заявка, история бронирований и отзыв после проведенного мероприятия.</p>
        </div>
        <div class="benefit-list">
            <div><strong>01</strong><span>Быстрая регистрация и вход в личный кабинет</span></div>
            <div><strong>02</strong><span>История заявок и понятные статусы брони</span></div>
            <div><strong>03</strong><span>Каталог помещений с фотографиями и описанием</span></div>
            <div><strong>04</strong><span>Отзывы клиентов после завершения банкета</span></div>
        </div>
    </div>
</section>

<?php if ($reviews) { ?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <p class="eyebrow">Отзывы</p>
            <h2>Мнения клиентов</h2>
        </div>
        <div class="reviews-grid">
            <?php foreach ($reviews as $review) { ?>
                <article class="review-card">
                    <div class="stars"><?php echo str_repeat('★', (int)$review['rating']); ?></div>
                    <p><?php echo h($review['text']); ?></p>
                    <span><?php echo h($review['full_name']); ?> · <?php echo h($review['room_name']); ?></span>
                </article>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
