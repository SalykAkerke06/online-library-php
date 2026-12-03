
<?php
require_once 'db.php';
require_once 'auth_check.php';

// Session тексеру
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CSRF токен жасау
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$book_id = (int)($_GET['book_id'] ?? $_POST['book_id'] ?? 0);
$error = '';

if ($book_id <= 0) {
    die('Кітап табылмады!');
}

// Кітапты деректер базасынан алу
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die('Мұндай кітап жоқ!');
}

// Пікір жіберу
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $reviewer_name = trim($_POST['reviewer_name'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $token = $_POST['csrf_token'] ?? '';

    // CSRF тексеру
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Қауіпсіздік қатесі! Бетті жаңартып көріңіз.';
    } elseif ($reviewer_name === '' || $comment === '') {
        $error = 'Барлық өрісті толтырыңыз!';
    } elseif (mb_strlen($reviewer_name) > 100) {
        $error = 'Атыңыз 100 таңбадан аспауы керек!';
    } elseif (mb_strlen($comment) > 2000) {
        $error = 'Пікір 2000 таңбадан аспауы керек!';
    } else {

        // SQL Injection-тен қорғалған сұраныс
        $stmt = $pdo->prepare(
            "INSERT INTO reviews (book_id, reviewer_name, comment)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $book_id,
            $reviewer_name,
            $comment
        ]);

        header("Location: add_review.php?book_id=$book_id&success=1");
        exit;
    }
}

// Кітаптың пікірлерін алу
$stmt = $pdo->prepare(
    "SELECT * FROM reviews
     WHERE book_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$book_id]);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="kk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Кітапқа пікір қалдыру</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f7f3e9;
    color: #205c4b;
}

.container {
    max-width: 850px;
    margin: 60px auto;
    padding: 20px;
}

.card {
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.06);
}

h1, h2 {
    color: #205c4b;
}

.book-title {
    color: #b88945;
    margin-bottom: 30px;
}

label {
    display: block;
    margin: 18px 0 8px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 14px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 16px;
}

textarea {
    min-height: 130px;
    resize: vertical;
}

button, .back-link {
    display: inline-block;
    margin-top: 20px;
    padding: 13px 22px;
    border: none;
    border-radius: 10px;
    background: #205c4b;
    color: white;
    text-decoration: none;
    font-size: 15px;
    cursor: pointer;
}

button:hover, .back-link:hover {
    background: #174536;
}

.success {
    padding: 12px;
    background: #e2f4e8;
    color: #23633d;
    border-radius: 8px;
}

.error {
    padding: 12px;
    background: #ffe5e5;
    color: #a52a2a;
    border-radius: 8px;
}

.review {
    background: #f7f8f5;
    padding: 18px;
    border-radius: 12px;
    border-left: 5px solid #b88945;
    margin-top: 15px;
}

.review small {
    color: #888;
}

@media(max-width: 600px) {
    .container {
        margin: 20px auto;
    }

    .card {
        padding: 22px;
    }
}
</style>
</head>

<body>

<div class="container">
<div class="card">

    <h1>Кітапқа пікір қалдыру</h1>

    <h3 class="book-title">
        <?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?>
    </h3>

    <?php if (isset($_GET['success'])): ?>
        <p class="success">Пікір сәтті сақталды!</p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="book_id"
               value="<?= $book_id ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Атыңыз:</label>

        <input type="text"
               name="reviewer_name"
               maxlength="100"
               required>

        <label>Пікіріңіз:</label>

        <textarea name="comment"
                  maxlength="2000"
                  required></textarea>

        <button type="submit">Пікір жіберу</button>

    </form>

    <a class="back-link" href="books.php">
        ← Кітаптар каталогына қайту
    </a>

    <hr style="margin:35px 0;">

    <h2>Оқырмандар пікірлері</h2>

    <?php if (count($reviews) > 0): ?>

        <?php foreach ($reviews as $review): ?>

            <div class="review">

                <strong>
                    <?= htmlspecialchars(
                        $review['reviewer_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </strong>

                <p>
                    <?= nl2br(htmlspecialchars(
                        $review['comment'],
                        ENT_QUOTES,
                        'UTF-8'
                    )) ?>
                </p>

                <small>
                    <?= htmlspecialchars(
                        $review['created_at'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </small>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Әзірге пікір жоқ. Бірінші болып пікір қалдырыңыз!</p>

    <?php endif; ?>

</div>
</div>

</body>
</html>
