<?php
include_once "./session.php";
include_once "./db.php";

if (!is_authorized()) {
    header("Location: login.php");
    exit();
}

$query = <<<EOL
SELECT 
    r.id as request_id,
    r.training_type,
    r.desired_date,
    r.training_time,
    r.status_id,
    u.firstname,
    u.middlename,
    u.lastname,
    u.username,
    s.status_name
FROM requests r
JOIN users u ON r.user_id = u.id
LEFT JOIN statuses s ON r.status_id = s.id
ORDER BY r.id DESC
EOL;

$result = $mysqli->query($query);
$requests = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Админка - Все заявки</title>
</head>
<body>
    <?php include "./nav.php"; ?>
    
    <h2>Все заявки</h2>
    
    <div id="requests">
        <?php if (empty($requests)): ?>
            <p>Заявок пока нет.</p>
        <?php else: ?>
            <?php foreach ($requests as $request): ?>
                <div class="request" style="border:1px solid #500b0b; padding:10px; margin:10px 0;">
                    <div><strong>Заявка №<?= $request['request_id'] ?></strong></div>
                    <div>Пользователь: <?= $request['lastname'] ?> <?= $request['firstname'] ?> <?= $request['middlename'] ?> 
                       (<?= $request['username'] ?>)</div>
                    <div>Тип тренировки: <?= $request['training_type'] ?></div>
                    <div>Дата: <?= $request['desired_date'] ?></div>
                    <div>Время: <?= $request['training_time'] ?></div>
                    <div>Статус: <?= $request['status_name'] ?? 'Неизвестно' ?></div>
                    
                    <div>
                        <a href="edit.php?request_id=<?= $request['request_id'] ?>">Изменить статус</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>