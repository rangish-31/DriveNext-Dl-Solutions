<?php
// login.php - handle login
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    echo '<p>Invalid credentials.</p>';
    echo '<p><a href="login.html">Go back</a></p>';
    exit;
}

$stmt = $pdo->prepare('SELECT id, fullname, password_hash FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    echo '<p>Email or password is incorrect.</p>';
    echo '<p><a href="login.html">Go back</a></p>';
    exit;
}

// Success: set session and redirect to welcome
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['fullname'];

header('Location: welcome.php');
exit;

?>
