<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function is_user_logged_in()
{
    return isset($_SESSION['user_id']);
}

function require_user()
{
    if (!is_user_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function is_admin_logged_in()
{
    return isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true;
}

function require_admin()
{
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function validate_login($login)
{
    return preg_match('/^[A-Za-z0-9]{6,}$/', $login) === 1;
}

function validate_date_ru($date)
{
    if (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $date)) {
        return false;
    }
    $parts = explode('.', $date);
    return checkdate((int)$parts[1], (int)$parts[0], (int)$parts[2]);
}

function date_ru_to_sql($date)
{
    $parts = explode('.', $date);
    return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
}

function date_sql_to_ru($date)
{
    if (!$date) {
        return '';
    }
    $parts = explode('-', $date);
    if (count($parts) !== 3) {
        return $date;
    }
    return $parts[2] . '.' . $parts[1] . '.' . $parts[0];
}

function status_label($status)
{
    switch ($status) {
        case 'new':
            return 'Новая';
        case 'appointed':
            return 'Банкет назначен';
        case 'completed':
            return 'Банкет завершен';
        default:
            return 'Неизвестно';
    }
}

function status_class($status)
{
    switch ($status) {
        case 'appointed':
            return 'status-appointed';
        case 'completed':
            return 'status-completed';
        default:
            return 'status-new';
    }
}

function payment_label($payment)
{
    return $payment === 'card' ? 'Банковская карта' : 'Наличные';
}

function get_flash()
{
    if (!isset($_SESSION['flash'])) {
        return '';
    }
    $message = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $message;
}

function set_flash($message)
{
    $_SESSION['flash'] = $message;
}
