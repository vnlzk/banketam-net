<?php
$isAdminPage = true;
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$allowedStatuses = array('new', 'appointed', 'completed');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $reservationId = (int)(isset($_POST['reservation_id']) ? $_POST['reservation_id'] : 0);
    $status = isset($_POST['status']) ? $_POST['status'] : 'new';
    if (in_array($status, $allowedStatuses, true)) {
        $stmt = $pdo->prepare('UPDATE reservations SET status = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute(array($status, $reservationId));
        set_flash('Статус заявки №' . $reservationId . ' обновлен.');
    }
    header('Location: index.php?' . http_build_query($_GET));
    exit;
}

$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';
$roomFilter = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 5;
$offset = ($page - 1) * $perPage;

$where = array();
$params = array();

if ($statusFilter !== '' && in_array($statusFilter, $allowedStatuses, true)) {
    $where[] = 'res.status = ?';
    $params[] = $statusFilter;
}
if ($roomFilter > 0) {
    $where[] = 'res.room_id = ?';
    $params[] = $roomFilter;
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$orderSql = 'res.created_at DESC';
if ($sort === 'date_asc') {
    $orderSql = 'res.banquet_date ASC';
} elseif ($sort === 'date_desc') {
    $orderSql = 'res.banquet_date DESC';
} elseif ($sort === 'name_asc') {
    $orderSql = 'u.full_name ASC';
}

$countStmt = $pdo->prepare("SELECT COUNT(*) AS total FROM reservations res JOIN users u ON u.id = res.user_id JOIN rooms rm ON rm.id = res.room_id $whereSql");
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));

$sql = "SELECT res.*, u.full_name, u.phone, u.email, u.login, rm.name AS room_name
    FROM reservations res
    JOIN users u ON u.id = res.user_id
    JOIN rooms rm ON rm.id = res.room_id
    $whereSql
    ORDER BY $orderSql
    LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reservations = $stmt->fetchAll();

$rooms = $pdo->query('SELECT * FROM rooms ORDER BY id')->fetchAll();
$stats = array(
    'users' => (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'reservations' => (int)$pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn(),
    'new' => (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'new'")->fetchColumn(),
    'reviews' => (int)$pdo->query('SELECT COUNT(*) FROM reviews')->fetchColumn()
);

$pageTitle = 'Админ-панель — Банкетам.Нет';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="admin-hero">
    <div class="container admin-top">
        <div>
            <p class="eyebrow">Администратор</p>
            <h1>Панель управления заявками</h1>
            <p>Просмотр, фильтрация, сортировка и изменение статусов бронирования.</p>
        </div>
        <a class="btn btn-outline light" href="logout.php">Выйти</a>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="stats-grid">
            <div><span>Пользователи</span><strong><?php echo $stats['users']; ?></strong></div>
            <div><span>Всего заявок</span><strong><?php echo $stats['reservations']; ?></strong></div>
            <div><span>Новые</span><strong><?php echo $stats['new']; ?></strong></div>
            <div><span>Отзывы</span><strong><?php echo $stats['reviews']; ?></strong></div>
        </div>

        <form method="get" class="admin-filters">
            <label>Статус
                <select name="status">
                    <option value="">Все</option>
                    <?php foreach ($allowedStatuses as $statusItem) { ?>
                        <option value="<?php echo h($statusItem); ?>" <?php echo $statusFilter === $statusItem ? 'selected' : ''; ?>><?php echo h(status_label($statusItem)); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>Помещение
                <select name="room_id">
                    <option value="0">Все</option>
                    <?php foreach ($rooms as $room) { ?>
                        <option value="<?php echo (int)$room['id']; ?>" <?php echo $roomFilter === (int)$room['id'] ? 'selected' : ''; ?>><?php echo h($room['name']); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>Сортировка
                <select name="sort">
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Сначала новые</option>
                    <option value="date_asc" <?php echo $sort === 'date_asc' ? 'selected' : ''; ?>>Дата банкета ↑</option>
                    <option value="date_desc" <?php echo $sort === 'date_desc' ? 'selected' : ''; ?>>Дата банкета ↓</option>
                    <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>ФИО клиента А-Я</option>
                </select>
            </label>
            <button class="btn btn-primary" type="submit">Применить</button>
            <a class="btn btn-outline" href="index.php">Сбросить</a>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Клиент</th>
                        <th>Контакты</th>
                        <th>Помещение</th>
                        <th>Дата</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$reservations) { ?>
                        <tr><td colspan="8">Заявки не найдены.</td></tr>
                    <?php } ?>
                    <?php foreach ($reservations as $item) { ?>
                        <tr>
                            <td><?php echo (int)$item['id']; ?></td>
                            <td>
                                <strong><?php echo h($item['full_name']); ?></strong><br>
                                <small><?php echo h($item['login']); ?></small>
                            </td>
                            <td><?php echo h($item['phone']); ?><br><small><?php echo h($item['email']); ?></small></td>
                            <td><?php echo h($item['room_name']); ?></td>
                            <td><?php echo h(date_sql_to_ru($item['banquet_date'])); ?></td>
                            <td><?php echo h(payment_label($item['payment_method'])); ?></td>
                            <td><span class="status-badge <?php echo h(status_class($item['status'])); ?>"><?php echo h(status_label($item['status'])); ?></span></td>
                            <td>
                                <form method="post" class="status-form">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="reservation_id" value="<?php echo (int)$item['id']; ?>">
                                    <select name="status">
                                        <?php foreach ($allowedStatuses as $statusItem) { ?>
                                            <option value="<?php echo h($statusItem); ?>" <?php echo $item['status'] === $statusItem ? 'selected' : ''; ?>><?php echo h(status_label($statusItem)); ?></option>
                                        <?php } ?>
                                    </select>
                                    <button class="btn btn-small" type="submit">Сохранить</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php if ($totalPages > 1) { ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                    <?php
                    $query = $_GET;
                    $query['page'] = $i;
                    ?>
                    <a class="<?php echo $i === $page ? 'active' : ''; ?>" href="?<?php echo h(http_build_query($query)); ?>"><?php echo $i; ?></a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
