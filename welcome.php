<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$name = htmlspecialchars($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="form-box welcome-container">
            <h2>Welcome, <?php echo $name; ?>!</h2>
            <p>You have successfully logged in to your account.</p>
            <p><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></p>
        </div>
    </div>
</body>
</html>
