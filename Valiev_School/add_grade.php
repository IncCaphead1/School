<?php include 'config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)$_POST['student_id'];
    $schedule_id = (int)$_POST['schedule_id'];
    $grade_value = (int)$_POST['grade_value'];
    $teacher_id = (int)$_POST['teacher_id'];
    $grade_date = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO grades (student_id, schedule_id, grade_value, grade_date, teacher_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisi", $student_id, $schedule_id, $grade_value, $grade_date, $teacher_id);
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">✅ Оценка успешно выставлена!</div>';
    } else {
        $message = '<div class="alert alert-error">❌ Ошибка: ' . $conn->error . '</div>';
    }
    $stmt->close();
}
$schedule_list = $conn->query("
    SELECT schedule_id, lesson_date, sub.name AS subject, class_name, lesson_number
    FROM schedule
    JOIN subjects sub ON schedule.subject_id = sub.subject_id
    ORDER BY lesson_date DESC
");
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Выставить оценку</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
    <div class="header"><h1>➕ Выставить оценку</h1></div>
    <div class="content">
        <?= $message ?>
        <div class="form-card">
            <form method="post">
                <div class="form-group"><label>ID ученика</label><input type="number" name="student_id" required></div>
                <div class="form-group">
                    <label>Урок из расписания</label>
                    <select name="schedule_id" required>
                        <option value="">-- выберите урок --</option>
                        <?php while ($row = $schedule_list->fetch_assoc()): ?>
                            <option value="<?= $row['schedule_id'] ?>">
                                <?= $row['lesson_date'] ?> | <?= htmlspecialchars($row['subject']) ?> | <?= $row['class_name'] ?> (№<?= $row['lesson_number'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group"><label>Оценка (1-5)</label><input type="number" name="grade_value" min="1" max="5" required></div>
                <div class="form-group"><label>ID учителя</label><input type="number" name="teacher_id" required></div>
                <button type="submit">Поставить оценку</button>
            </form>
        </div>
        <a href="index.php" class="back-link">← На главную</a>
    </div>
</div>
</body>
</html>