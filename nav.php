<?php
include_once "./session.php";
?>
<nav>
    <?php if (is_authorized()): ?>
        <a href="logout.php" class="btn btn-danger">Выход</a>
        <?php if (get_session_user_role() == 1): ?>
            <a href="account.php">Личный кабинет</a>
            <a href="add.php">Новая заявка</a>
        <?php else: ?>
            <a href="admin.php">Админка</a>
        <?php endif; ?>
    <?php else: ?>
        <a href="register.php">Регистрация</a>
        <a href="login.php">Авторизация</a>
    <?php endif; ?>
</nav>