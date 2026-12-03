
<?php
session_start();
require_once 'db.php';

// Жүйеге кірмеген адамды кіру бетіне жіберу
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Пайдаланушы мәліметтерін базадан алу
$stmt = $pdo->prepare(
    "SELECT id, username, email, role FROM users WHERE id = ?"
);
$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Пайдаланушы табылмады!");
}

// Осы пайдаланушы жіберген хабарламаларды алу
$msgStmt = $pdo->prepare(
    "SELECT id, subject, message, created_at
     FROM messages
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
$msgStmt->execute([$_SESSION['user_id']]);

$myMessages = $msgStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Менің профилім</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .profile-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .profile-container h2 {
            text-align: center;
            color: #205c4b;
            margin-bottom: 30px;
        }

        .profile-info {
            background: #f7f8f5;
            padding: 16px;
            margin-bottom: 15px;
            border-radius: 8px;
            color: #205c4b;
        }

        .profile-container a {
            display: block;
            text-align: center;
            padding: 14px;
            margin-top: 15px;
            background: #205c4b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .profile-container a:hover {
            background: #174638;
        }

        .my-message {
            background: #f7f8f5;
            padding: 18px;
            margin-bottom: 15px;
            border-radius: 8px;
            color: #205c4b;
        }

        .my-message h3 {
            margin-top: 0;
        }

        .message-date {
            color: #777;
            font-size: 13px;
        }

        .empty-message {
            text-align: center;
            color: #777;
            padding: 15px;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="profile-container">

    <h2>Менің профилім</h2>

    <div class="profile-info">
        <strong>Пайдаланушы ID:</strong>
        <?= (int)$user['id'] ?>
    </div>

    <div class="profile-info">
        <strong>Аты-жөні:</strong>
        <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div class="profile-info">
        <strong>Email:</strong>
        <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div class="profile-info">
        <strong>Рөлі:</strong>
        <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
    </div>

    <h2>Менің хабарламаларым</h2>

    <?php if (count($myMessages) > 0): ?>

        <?php foreach ($myMessages as $msg): ?>

            <div class="my-message">

                <h3>
                    <?= htmlspecialchars($msg['subject'], ENT_QUOTES, 'UTF-8') ?>
                </h3>

                <p>
                    <?= nl2br(htmlspecialchars($msg['message'], ENT_QUOTES, 'UTF-8')) ?>
                </p>

                <div class="message-date">
                    Жіберілген күні:
                    <?= htmlspecialchars($msg['created_at'], ENT_QUOTES, 'UTF-8') ?>
                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p class="empty-message">
            Сіз әзірге хабарлама жібермедіңіз.
        </p>

    <?php endif; ?>

    <a href="message_form.php">
        ✉ Әкімшіге хабарлама жіберу
    </a>

    <a href="books.php">
        Кітаптарға қайту
    </a>

</div>

</body>
</html>
