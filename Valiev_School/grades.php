<?php include 'config.php';
$grades = null;
$student_info = null;
if (isset($_GET['student_id']) && is_numeric($_GET['student_id'])) {
    $sid = (int)$_GET['student_id'];
    $info = $conn->query("SELECT last_name, first_name, class_name FROM students WHERE student_id = $sid");
    $student_info = $info->fetch_assoc();
    $query = "SELECT s.lesson_date, sub.name AS subject, g.grade_value, t.last_name AS teacher
              FROM grades g
              JOIN schedule s ON g.schedule_id = s.schedule_id
              JOIN subjects sub ON s.subject_id = sub.subject_id
              JOIN teachers t ON g.teacher_id = t.teacher_id
              WHERE g.student_id = $sid
              ORDER BY s.lesson_date DESC";
    $grades = $conn->query($query);
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Оценки ученика</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
    <div class="header"><h1>📖 Оценки ученика</h1></div>
    <div class="content">
        <div class="form-card">
            <form method="get">
                <div class="form-group"><label>ID ученика</label><input type="number" name="student_id" required placeholder="Введите ID из списка учеников"></div>
                <button type="submit">Показать оценки</button>
            </form>
        </div>

        <?php if ($student_info): ?>
            <h3 style="margin: 20px 0 10px 0;"><?= htmlspecialchars($student_info['last_name'] . ' ' . $student_info['first_name']) ?> (<?= $student_info['class_name'] ?>)</h3>
            <?php if ($grades && $grades->num_rows > 0): ?>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>Дата урока</th><th>Предмет</th><th>Оценка</th><th>Учитель</th></tr></thead>
                        <tbody>
                        <?php while ($row = $grades->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['lesson_date'] ?></td>
                                <td><?= htmlspecialchars($row['subject']) ?></td>
                                <td><strong style="background:#eef2ff; padding:4px 8px; border-radius:30px;"><?= $row['grade_value'] ?></strong></td>
                                <td><?= htmlspecialchars($row['teacher']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-error">Нет оценок у этого ученика.</div>
            <?php endif; ?>
        <?php endif; ?>
        <a href="index.php" class="back-link">← На главную</a>
    </div>
</div>
</body>
</html>