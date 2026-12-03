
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

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $genre = trim($_POST["genre"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($title == "" || $author == "" || $genre == "") {
        $error = "Міндетті өрістерді толтырыңыз!";
    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO books (title, author, genre, description)
             VALUES (:title, :author, :genre, :description)"
        );

        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':genre' => $genre,
            ':description' => $description
        ]);

        header("Location: admin.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Кітап қосу</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .add-container {
            max-width: 550px;
            margin: 50px auto;
            padding: 35px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .add-container h2 {
            text-align: center;
            color: #205c4b;
            margin-bottom: 25px;
        }

        .add-container input,
        .add-container textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 13px;
            margin: 10px 0 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        .add-container textarea {
            min-height: 120px;
        }

        .add-container button {
            width: 100%;
            padding: 14px;
            background: #205c4b;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .error {
            color: #b3261e;
            text-align: center;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="add-container">

    <h2>Жаңа кітап қосу</h2>

    <?php if ($error != ""): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Кітап атауы:</label>
        <input type="text" name="title" required>

        <label>Автор:</label>
        <input type="text" name="author" required>

        <label>Жанры:</label>
        <input type="text" name="genre" required>

        <label>Сипаттамасы:</label>
        <textarea name="description"></textarea>

        <button type="submit">Кітапты сақтау</button>

    </form>

</div>

</body>
</html>
