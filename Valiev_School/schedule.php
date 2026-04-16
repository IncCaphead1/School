<?php include 'config.php';
$schedule = null;
$selected_class = '';
if (isset($_GET['class_name'])) {
    $selected_class = $_GET['class_name'];
    $stmt = $conn->prepare("
        SELECT lesson_date, lesson_number, sub.name AS subject, t.last_name AS teacher, classroom
        FROM schedule s
        JOIN subjects sub ON s.subject_id = sub.subject_id
        JOIN teachers t ON s.teacher_id = t.teacher_id
        WHERE s.class_name = ?
        ORDER BY lesson_date, lesson_number
    ");
    $stmt->bind_param("s", $selected_class);
    $stmt->execute();
    $schedule = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Расписание</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
    <div class="header"><h1>📅 Расписание занятий</h1></div>
    <div class="content">
        <div class="form-card">
            <form method="get">
                <div class="form-group"><label>Название класса (например, 10А)</label><input type="text" name="class_name" value="<?= htmlspecialchars($selected_class) ?>" required></div>
                <button type="submit">Показать расписание</button>
            </form>
        </div>

        <?php if ($selected_class !== ''): ?>
            <h3 style="margin-top: 20px;">Класс: <?= htmlspecialchars($selected_class) ?></h3>
            <?php if ($schedule && $schedule->num_rows > 0): ?>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>Дата</th><th>Урок №</th><th>Предмет</th><th>Учитель</th><th>Кабинет</th></tr></thead>
                        <tbody>
                        <?php while ($row = $schedule->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['lesson_date'] ?></td>
                                <td><?= $row['lesson_number'] ?></td>
                                <td><?= htmlspecialchars($row['subject']) ?></td>
                                <td><?= htmlspecialchars($row['teacher']) ?></td>
                                <td><?= htmlspecialchars($row['classroom'] ?: '—') ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-error">Расписание для класса <?= htmlspecialchars($selected_class) ?> не найдено.</div>
            <?php endif; ?>
        <?php endif; ?>
        <a href="index.php" class="back-link">← На главную</a>
    </div>
</div>
</body>
</html>