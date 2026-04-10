<?php
include_once "./session.php";
include_once "./db.php";

if (!is_authorized()) {
    header("Location: login.php");
    exit();
}

$user_id = get_session_user_id();

// Получаем логин пользователя
$query_user = "SELECT username FROM users WHERE id = $user_id";
$result_user = $mysqli->query($query_user);
$user = $result_user->fetch_assoc();
$username = $user['username'];

$query = "
    SELECT r.*, s.status_name 
    FROM requests r
    LEFT JOIN statuses s ON r.status_id = s.id
    WHERE r.user_id = $user_id
    ORDER BY r.id DESC
";

$result = $mysqli->query($query);
$requests = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "nav.php"; ?>

    <h2>Мои заявки — <?= $username ?></h2>
    
    <div id="requests">
        <?php if (empty($requests)): ?>
            <p>Заявок пока нет.</p>
        <?php else: ?>
            <?php foreach ($requests as $request): ?>
                <div class="request" style="border:1px solid #500b0b; padding:10px; margin:10px 0;">
                    <div><strong>Заявка №<?= $request['id'] ?></strong></div>
                    <div>Тип тренировки: <?= $request['training_type'] ?></div>
                    <div>Дата: <?= $request['desired_date'] ?></div>
                    <div>Время: <?= $request['training_time'] ?></div>
                    <div>Статус: <?= $request['status_name'] ?? 'Новая заявка' ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>