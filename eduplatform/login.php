<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$file = __DIR__ . '/users.json';
if (!file_exists($file)) file_put_contents($file, json_encode([]));

$users = json_decode(file_get_contents($file), true);

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    header("Location: login.html?error=Введите+email+и+пароль");
    exit();
}

if (!isset($users[$email])) {
    header("Location: login.html?error=Аккаунт+не+найден");
    exit();
}

if (!password_verify($password, $users[$email]['password'])) {
    header("Location: login.html?error=Неверный+пароль");
    exit();
}

$_SESSION['email'] = $email;
$_SESSION['firstName'] = $users[$email]['firstName'];
$_SESSION['lastName'] = $users[$email]['lastName'];

header("Location: account.php");
exit();
?>
