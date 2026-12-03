
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
    <h1>Онлайн кітапханаға қош келдіңіз!</h1>
</header>

<nav>
    <a href="index.php">Басты бет</a>
    <a href="books.php">Кітаптар</a>

    <?php if (isset($_SESSION['user_id'])): ?>

        <a href="id_student.php">Студенттер</a>
        <a href="profile.php">Жеке кабинет</a>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin.php">Әкімші панелі</a>
        <?php endif; ?>

        <a href="logout.php">Шығу</a>

    <?php else: ?>

        <a href="login.php">Кіру</a>
        <a href="register.php">Тіркелу</a>
        <a href="id_student.php">Студенттер</a>

    <?php endif; ?>
</nav>
