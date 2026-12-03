
<?php
session_start();
require_once 'db.php';

// Тек әкімшіге рұқсат беру
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit;
}

// CSRF токенін жасау
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";

// Пайдаланушы рөлін өзгерту
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Қауіпсіздік қатесі!");
    }

    $userId = (int)($_POST['user_id'] ?? 0);
    $newRole = $_POST['role'] ?? '';

    if ($userId === (int)$_SESSION['user_id']) {
        $message = "Өз рөліңізді өзгерте алмайсыз!";
    } elseif (in_array($newRole, ['admin', 'user'], true)) {

        $stmt = $pdo->prepare(
            "UPDATE users SET role = ? WHERE id = ?"
        );
        $stmt->execute([$newRole, $userId]);

        $message = "Пайдаланушы рөлі жаңартылды!";
    }
}

// Жалпы сандар
$usersCount = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$booksCount = $pdo->query(
    "SELECT COUNT(*) FROM books"
)->fetchColumn();

$reviewsCount = $pdo->query(
    "SELECT COUNT(*) FROM reviews"
)->fetchColumn();

$messagesCount = $pdo->query(
    "SELECT COUNT(*) FROM messages"
)->fetchColumn();

// Пайдаланушылар тізімі
$stmt = $pdo->query(
    "SELECT id, username, email, role
     FROM users
     ORDER BY id ASC"
);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Әкімші панелі</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .admin-container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 20px;
        }

        .admin-container h2 {
            text-align: center;
            color: #205c4b;
            margin-bottom: 30px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .stat-card h3 {
            color: #205c4b;
        }

        .stat-card p {
            font-size: 28px;
            font-weight: bold;
        }

        .admin-table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        .admin-table th {
            background: #205c4b;
            color: white;
            padding: 15px;
        }

        .admin-table td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .admin-table select,
        .admin-table button {
            padding: 8px;
            border-radius: 6px;
        }

        .admin-table button {
            background: #205c4b;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message {
            text-align: center;
            color: #205c4b;
            margin-bottom: 20px;
        }

        .messages-link {
            display: block;
            width: fit-content;
            margin: 30px auto;
            padding: 15px 25px;
            background: #205c4b;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }

        .messages-link:hover {
            background: #174638;
        }

        @media (max-width: 700px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .admin-table {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="admin-container">

    <h2>Әкімші панелі</h2>

    <div class="stats">

        <div class="stat-card">
            <h3>Пайдаланушылар</h3>
            <p><?= (int)$usersCount ?></p>
        </div>

        <div class="stat-card">
            <h3>Кітаптар</h3>
            <p><?= (int)$booksCount ?></p>
        </div>

        <div class="stat-card">
            <h3>Пікірлер</h3>
            <p><?= (int)$reviewsCount ?></p>
        </div>

        <div class="stat-card">
            <h3>Хабарламалар</h3>
            <p><?= (int)$messagesCount ?></p>
        </div>

    </div>

    <!-- Хабарламаларды көру -->
    <a href="send_message.php" class="messages-link">
        ✉ Хабарламаларды көру
    </a>

    <h2>Пайдаланушыларды басқару</h2>

    <?php if ($message): ?>
        <p class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <table class="admin-table">

        <tr>
            <th>ID</th>
            <th>Аты-жөні</th>
            <th>Email</th>
            <th>Рөлі</th>
            <th>Өзгерту</th>
        </tr>

        <?php foreach ($users as $user): ?>

        <tr>
            <td><?= (int)$user['id'] ?></td>

            <td>
                <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td>
                <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td>
                <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td>
                <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <input
                            type="hidden"
                            name="user_id"
                            value="<?= (int)$user['id'] ?>"
                        >

                        <select name="role">
                            <option value="user"
                                <?= $user['role'] === 'user' ? 'selected' : '' ?>>
                                User
                            </option>

                            <option value="admin"
                                <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                                Admin
                            </option>
                        </select>

                        <button type="submit">Сақтау</button>

                    </form>

                <?php else: ?>
                    Өз аккаунтың
                <?php endif; ?>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
