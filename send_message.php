
<?php
session_start();
require_once 'db.php';

// Тек әкімші кіре алады
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit;
}

// CSRF токені
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";

// Хабарламаны өшіру
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Қауіпсіздік қатесі!");
    }

    $messageId = (int)($_POST['message_id'] ?? 0);

    if ($messageId > 0) {
        $stmt = $pdo->prepare(
            "DELETE FROM messages WHERE id = ?"
        );
        $stmt->execute([$messageId]);

        header("Location: send_message.php");
        exit;
    }
}

// Хабарламаларды алу
$sql = "SELECT messages.*, users.username, users.email
        FROM messages
        JOIN users ON messages.user_id = users.id
        ORDER BY messages.created_at DESC";

$stmt = $pdo->query($sql);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Келген хабарламалар</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .delete-btn {
            background: #b94b4b;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 15px;
        }

        .delete-btn:hover {
            background: #963737;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<main class="catalog-page">

    <h2>Келген хабарламалар</h2>

    <?php if (count($messages) > 0): ?>

        <?php foreach ($messages as $msg): ?>

            <div class="book-card" style="padding:20px; margin-bottom:20px;">

                <h3>
                    <?= htmlspecialchars($msg['subject'], ENT_QUOTES, 'UTF-8') ?>
                </h3>

                <p>
                    <strong>Жіберуші:</strong>
                    <?= htmlspecialchars($msg['username'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($msg['email'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>Хабарлама:</strong><br>
                    <?= nl2br(htmlspecialchars($msg['message'], ENT_QUOTES, 'UTF-8')) ?>
                </p>

                <small>
                    <?= htmlspecialchars($msg['created_at'], ENT_QUOTES, 'UTF-8') ?>
                </small>

                <form method="POST"
                      onsubmit="return confirm('Осы хабарламаны өшіргіңіз келе ме?');">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                    <input type="hidden"
                           name="message_id"
                           value="<?= (int)$msg['id'] ?>">

                    <button type="submit" class="delete-btn">
                        🗑 Өшіру
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Әзірге хабарламалар жоқ.</p>

    <?php endif; ?>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
