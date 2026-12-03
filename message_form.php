
<?php
session_start();
require_once 'db.php';

// Жүйеге кірмеген пайдаланушыны кіру бетіне жіберу
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// CSRF токенін жасау
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

// Хабарламаны жіберу
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Қауіпсіздік қатесі!");
    }

    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($subject === "" || $message === "") {
        $error = "Барлық өрісті толтырыңыз!";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO messages (user_id, subject, message)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $subject,
            $message
        ]);

        $success = "Хабарлама сәтті жіберілді!";
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Хабарлама жіберу</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .message-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .message-container h2 {
            text-align: center;
            color: #205c4b;
            margin-bottom: 25px;
        }

        .message-container input,
        .message-container textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 13px;
            margin: 10px 0 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        .message-container textarea {
            min-height: 150px;
            resize: vertical;
        }

        .message-container button {
            width: 100%;
            padding: 14px;
            background: #205c4b;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .success {
            color: green;
            text-align: center;
        }

        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="message-container">

    <h2>Әкімшіге хабарлама жіберу</h2>

    <?php if ($success): ?>
        <p class="success">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Хабарлама тақырыбы:</label>

        <input type="text"
               name="subject"
               placeholder="Мысалы: Кітап туралы ұсыныс"
               required>

        <label>Хабарлама мәтіні:</label>

        <textarea name="message"
                  placeholder="Хабарламаңызды жазыңыз..."
                  required></textarea>

        <button type="submit">Жіберу</button>

    </form>

    <a href="profile.php">Профильге қайту</a>

</div>

</body>
</html>
