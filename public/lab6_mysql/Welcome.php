<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Особистий кабінет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card welcome">
    <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($_SESSION['username'], 0, 1))) ?></div>
    <h1>Вітаємо, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <p class="subtitle">Ви успішно авторизувалися.</p>
    <div class="profile">
        <p><strong>ID:</strong> <?= (int) $_SESSION['user_id'] ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
    </div>
    <a class="button danger" href="logout.php">Вийти</a>
</main>
</body>
</html>
