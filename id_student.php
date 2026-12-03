
<?php
require_once 'db.php';

$stmt = $pdo->query(
    "SELECT id, username, email, role FROM users ORDER BY id ASC"
);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Студенттер бөлімі</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f3e9;
            color: #205c4b;
        }

        .students {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #205c4b;
            color: white;
        }

        tr:hover {
            background: #f0f5f1;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="students">
    <h2>Студенттер бөлімі</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Аты-жөні</th>
            <th>Email</th>
            <th>Рөлі</th>
        </tr>

        <?php foreach ($students as $student): ?>
        <tr>
            <td><?= (int)$student['id'] ?></td>
            <td><?= htmlspecialchars($student['username']) ?></td>
            <td><?= htmlspecialchars($student['email']) ?></td>
            <td><?= htmlspecialchars($student['role']) ?></td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>
