<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: Welcome.php');
    exit;
}

$message = isset($_GET['registered']) ? 'Реєстрацію завершено. Тепер увійдіть.' : '';
$messageType = isset($_GET['registered']) ? 'success' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Заповніть усі поля.';
        $messageType = 'error';
    } else {
        $stmt = $mysqli->prepare('SELECT id, username, email, password FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        $validLogin = false;
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($userId, $storedUsername, $storedEmail, $storedPassword);
            $stmt->fetch();
            $validLogin = password_verify(md5($password), $storedPassword);
        }

        if ($validLogin) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $userId;
            $_SESSION['username'] = $storedUsername;
            $_SESSION['email'] = $storedEmail;
            $stmt->close();
            header('Location: Welcome.php');
            exit;
        }
        $stmt->close();
        $message = 'Неправильне ім’я користувача або пароль.';
        $messageType = 'error';
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизація</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
    <h1>Вхід</h1>
    <p class="subtitle">Авторизуйтеся для доступу до захищеної сторінки</p>
    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label for="username">Ім’я користувача</label>
        <input id="username" name="username" type="text" maxlength="50" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        <label for="password">Пароль</label>
        <input id="password" name="password" type="password" required>
        <button type="submit">Увійти</button>
    </form>
    <p class="switch">Немає акаунта? <a href="register.php">Зареєструватися</a></p>
</main>
</body>
</html>
