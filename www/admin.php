<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Daily Journal</title>
</head>
<body>
    <h1>Selamat datang, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p><a href="article.php">Kelola Article</a></p>
    <a href="logout.php">Logout</a>
</body>
</html>
