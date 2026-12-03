
<?php
session_start();
require_once 'db.php';

// Тек әкімшіге рұқсат
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit;
}

// Кітап ID тексеру
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = (int)$_GET['id'];

    $stmt = $pdo->prepare(
        "DELETE FROM books WHERE id = :id"
    );

    $stmt->execute([':id' => $id]);
}

header("Location: admin.php");
exit;
?>
