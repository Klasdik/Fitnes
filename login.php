<?php
include_once "./session.php";
include_once "./db.php";
if (is_authorized()) {
    header("Location: index.php");
}
$user_not_found = false;
$password_incorrect = false;
if ($_SERVER['REQUEST_METHOD'] == "POST") { # Проверка реквизитов
    $username = $_POST['username'];
    $password = $_POST['password'];
    $query = <<<EOL
    SELECT * FROM users WHERE
    username='$username' 
    EOL;
    $result = $mysqli->query($query);
    if ($result->num_rows == 0) {
        $user_not_found = true;
    } else {
        $user = $result->fetch_assoc();
        if ($password != $user['password']) {
            $password_incorrect = true;
        } else {
            authorize($user['id'], $user['role_id']);
            if (get_session_user_role() == 1) {
                header("Location: account.php");
            } else {
                header("Location: admin.php");
                
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include "./nav.php"; ?>
    <form id="login-form" method="post">
        <input name="username" required placeholder="Имя пользователя">
        <?php if ($user_not_found): ?>
            <p>Пользователь не найден</p>
        <?php endif; ?>
        <input type="password" name="password" required placeholder="Пароль">
        <?php if ($password_incorrect): ?>
            <p>Неправильный пароль</p>
        <?php endif; ?>
        <button type="submit">Войти</button>
    </form>
</body>

</html>