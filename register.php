<?php
// register.php - handle registration
require_once __DIR__ . '/db.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$errors = [];

if ($fullname === '') {
    $errors[] = 'Full name is required.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email is required.';
}
if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
}
if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
}

if (!empty($errors)) {
    // Simple error output. In production, redirect back with flash messages.
    foreach ($errors as $err) {
        echo '<p>' . htmlspecialchars($err) . '</p>';
    }
    echo '<p><a href="register.html">Go back</a></p>';
    exit;
}

// Check if email already exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo '<p>Email is already registered.</p>';
    echo '<p><a href="register.html">Go back</a></p>';
    exit;
}

// Hash password and insert
$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $pdo->prepare('INSERT INTO users (fullname, email, password_hash, created_at) VALUES (?, ?, ?, NOW())');
try {
    $insert->execute([$fullname, $email, $hash]);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Registration failed: ' . htmlspecialchars($e->getMessage());
    exit;
}

// Redirect to login with success message (simple)
header('Location: login.html');
exit;

?>
