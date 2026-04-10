<?php
include_once './session.php';
include_once './db.php';

if (!is_authorized()) {
    header("Location: login.php");
    exit();
}

$user_id = get_session_user_id();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $training_type = $_POST['training_type'] ?? '';
    $desired_date  = $_POST['desired_date'] ?? '';
    $training_time = $_POST['training_time'] ?? '';

    $query = <<<EOL
    INSERT INTO requests 
        (user_id, training_type, desired_date, training_time, status_id)
    VALUES 
        ('$user_id', '$training_type', '$desired_date', '$training_time', 1)
EOL;

    $mysqli->query($query);
    header("Location: account.php");
    exit();
}

// Получаем уникальные типы тренировок для выбора
$query = "SELECT DISTINCT training_type FROM requests WHERE training_type IS NOT NULL";
$result = $mysqli->query($query);
$types = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новая заявка</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    
    <script>
        function onCheckboxClick(){
            const checkbox = document.getElementById("agreed");
            const btn = document.getElementById("submit-button");
            btn.disabled = !checkbox.checked;
        }
    </script>
</head>
<body>
    <?php include "./nav.php"; ?>

    <h2>Новая заявка</h2>

    <form id="add-form" method="post">
        <label>Тип тренировки</label>
        <select name="training_type" required>
            <option value="">Выберите тип тренировки</option>
            <?php foreach ($types as $t): ?>
                <option value="<?= htmlspecialchars($t['training_type']) ?>">
                    <?= htmlspecialchars($t['training_type']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="desired_date">Желаемая дата</label>
        <input type="date" name="desired_date" required>

        <label for="training_time">Время</label>
        <input type="time" name="training_time" required>

        <div>
            <input type="checkbox" id="agreed" onclick="onCheckboxClick()">
            <label for="agreed">Ознакомлен с условиями</label>
        </div>

        <button type="submit" id="submit-button" disabled class="btn btn-primary">
            Отправить заявку
        </button>
    </form>
</body>
</html>