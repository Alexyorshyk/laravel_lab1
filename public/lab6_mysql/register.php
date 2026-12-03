<?php
session_start();
require_once 'config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $message = 'Заповніть усі поля.';
        $messageType = 'error';
    } elseif (mb_strlen($username) > 50) {
        $message = 'Ім’я користувача не може перевищувати 50 символів.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $message = 'Введіть коректну електронну пошту.';
        $messageType = 'error';
    } elseif (strlen($password) < 6) {
        $message = 'Пароль повинен містити щонайменше 6 символів.';
        $messageType = 'error';
    } else {
        $check = $mysqli->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
        $check->bind_param('ss', $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = 'Користувач із таким іменем або email уже існує.';
            $messageType = 'error';
        } else {
            // За умовою роботи пароль спочатку хешується md5(), а результат
            // додатково захищається password_hash(), щоб password_verify() працювала коректно.
            $passwordHash = password_hash(md5($password), PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $username, $email, $passwordHash);
            $stmt->execute();

            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реєстрація</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
    <h1>Реєстрація</h1>
    <p class="subtitle">Створіть обліковий запис</p>
    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post" action="register.php">
        <label for="username">Ім’я користувача</label>
        <input id="username" name="username" type="text" maxlength="50" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        <label for="email">Електронна пошта</label>
        <input id="email" name="email" type="email" maxlength="100" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <label for="password">Пароль</label>
        <input id="password" name="password" type="password" minlength="6" required>
        <button type="submit">Зареєструватися</button>
    </form>
    <p class="switch">Вже є акаунт? <a href="login.php">Увійти</a></p>
</main>
</body>
</html>
