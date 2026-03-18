<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$file = __DIR__ . '/users.json';
if (!file_exists($file)) file_put_contents($file, json_encode([]));

$users = json_decode(file_get_contents($file), true);

$firstName = trim($_POST['firstName'] ?? '');
$lastName = trim($_POST['lastName'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '' || $firstName === '' || $lastName === '') {
    header("Location: register.html?error=Заполните+все+поля");
    exit();
}

if (isset($users[$email])) {
    header("Location: register.html?error=Пользователь+с+таким+email+уже+существует");
    exit();
}

$users[$email] = [
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'firstName' => $firstName,
    'lastName' => $lastName
];

file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

$_SESSION['email'] = $email;
$_SESSION['firstName'] = $firstName;
$_SESSION['lastName'] = $lastName;

header("Location: account.php");
exit();
?>
