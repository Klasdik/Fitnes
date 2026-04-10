<?php
include_once './session.php';
include_once './db.php';

if (is_authorized()) {
    header("Location: index.php");
    exit();
}

$user_exist = false;
$phone_incorrect = false;
$password_mismatch = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $repeatpass = $_POST['repeatpass'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $birth_date = $_POST['birth_date'];

    $query = "SELECT username FROM users WHERE username = '$username'";
    $result = $mysqli->query($query);

    if ($password !== $repeatpass) {
        $password_mismatch = true;
    }

    if ($result->num_rows == 0) {
        if (!$password_mismatch) {
            
            $clean = preg_replace('/\D/', '', $phone); 
            if (strlen($clean) == 11) {
                
                $query = <<<EOL
                INSERT INTO users (username,password,firstname,middlename,lastname,
                    phone,birth_date,role_id)
                VALUES ('$username','$password','$firstname','$middlename','$lastname',
                    '$phone','$birth_date','1')
EOL;
                if ($mysqli->query($query)) {
                    $new_user_id = $mysqli->insert_id;
                    authorize($new_user_id, 1); // Создаем сессию
                    header("Location: account.php"); // Переходим в кабинет
                    exit();
                }
            } else {
                $phone_incorrect = true;
            }
        }
    } else {
        $user_exist = true;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "./nav.php"; ?>
    
    <form id="register-form" method="post">
        <input type="text" name="username" required placeholder="Имя пользователя">
        <?php if ($user_exist): ?>
            <p>Пользователь с таким именем уже существует</p>
        <?php endif; ?>

        <input type="password" name="password" required minlength="6" placeholder="Пароль">
        <input type="password" name="repeatpass" required minlength="6" placeholder="Повторите пароль">
        <?php if ($password_mismatch): ?>
            <p>Пароли не совпадают</p>
        <?php endif; ?>

        <input name="firstname" required placeholder="Имя">
        <input name="middlename" required placeholder="Фамилия">
        <input name="lastname" required placeholder="Отчество">
        
        <input type="tel" name="phone" required placeholder="8(999)999-99-99">
        <?php if ($phone_incorrect): ?>
            <p style="color:red">Неверный номер телефона!<br>
            Должно быть 11 цифр (например: 89991234567 или 8(999)123-45-67)</p>
        <?php endif; ?>

        <input type="date" name="birth_date" required placeholder="Дата рождения">
        
        <button type="submit">Регистрация</button>
    </form>
</body>
</html>