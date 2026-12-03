
<?php
require_once 'db.php';

$message = '';
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($email) && !empty($password)) {

        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = "Бұл Email бұрын тіркелген!";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (username, email, password)
                    VALUES (:username, :email, :password)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashedPassword
            ]);

            $message = "Тіркелу сәтті аяқталды!";
            $success = true;
        }

    } else {
        $message = "Барлық өрісті толтырыңыз!";
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Тіркелу | Онлайн кітапхана</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .register-container {
            max-width: 430px;
            margin: 60px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .register-container h2 {
            text-align: center;
            color: #205c4b;
            margin-bottom: 25px;
        }

        .register-container input {
            width: 100%;
            box-sizing: border-box;
            padding: 14px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        .register-container button {
            width: 100%;
            padding: 14px;
            background: #205c4b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .register-container button:hover {
            background: #174638;
        }

        .register-message {
            text-align: center;
            margin-top: 18px;
            color: #205c4b;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="register-container">

    <h2>Пайдаланушыны тіркеу</h2>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Атыңыз"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Құпиясөз"
            required
        >

        <button type="submit">Тіркелу</button>

    </form>

    <?php if ($message): ?>
        <p class="register-message">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

</div>

</body>
</html>
