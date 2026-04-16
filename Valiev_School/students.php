<?php include 'config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $last = $_POST['last_name'];
    $first = $_POST['first_name'];
    $middle = $_POST['middle_name'] ?: null;
    $birth = $_POST['birth_date'];
    $class = $_POST['class_name'];
    $stmt = $conn->prepare("INSERT INTO students (last_name, first_name, middle_name, birth_date, class_name) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $last, $first, $middle, $birth, $class);
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">✅ Ученик успешно добавлен!</div>';
    } else {
        $message = '<div class="alert alert-error">❌ Ошибка: ' . $conn->error . '</div>';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ученики</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>👥 Список учеников</h1>
    </div>
    <div class="content">
        <?= $message ?>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>ID</th><th>Фамилия</th><th>Имя</th><th>Класс</th></tr></thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT student_id, last_name, first_name, class_name FROM students ORDER BY class_name, last_name");
                while ($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $row['student_id'] ?></td>
                        <td><?= htmlspecialchars($row['last_name']) ?></td>
                        <td><?= htmlspecialchars($row['first_name']) ?></td>
                        <td><?= htmlspecialchars($row['class_name']) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="form-card">
            <h3 style="margin-bottom: 20px;">➕ Добавить нового ученика</h3>
            <form method="post">
                <div class="form-group"><label>Фамилия</label><input type="text" name="last_name" required></div>
                <div class="form-group"><label>Имя</label><input type="text" name="first_name" required></div>
                <div class="form-group"><label>Отчество</label><input type="text" name="middle_name"></div>
                <div class="form-group"><label>Дата рождения</label><input type="date" name="birth_date" required></div>
                <div class="form-group"><label>Класс (например, 10А)</label><input type="text" name="class_name" required></div>
                <button type="submit" name="add_student">Сохранить</button>
            </form>
        </div>
        <a href="index.php" class="back-link">← На главную</a>
    </div>
</div>
</body>
</html>