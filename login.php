
<?php
session_start();
require_once 'db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit();

    } else {
        $message = "Email немесе құпиясөз қате!";
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Жүйеге кіру</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .login-container {
            max-width: 430px;
            margin: 60px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .login-container h2 {
            text-align: center;
            color: #205c4b;
            margin-bottom: 25px;
        }

        .login-container input {
            width: 100%;
            box-sizing: border-box;
            padding: 14px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        .login-container button {
            width: 100%;
            padding: 14px;
            background: #205c4b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-container button:hover {
            background: #174638;
        }

        .login-message {
            text-align: center;
            color: #b3261e;
            margin-top: 18px;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="login-container">

    <h2>Жүйеге кіру</h2>

    <form method="POST">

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

        <button type="submit">Кіру</button>

    </form>

    <?php if ($message): ?>
        <p class="login-message">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

</div>

</body>
</html>
