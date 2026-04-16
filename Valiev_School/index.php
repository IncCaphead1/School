<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Школьный портал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Электронный журнал</h1>
        <p style="margin-top: 8px; opacity: 0.85;">Управление успеваемостью и расписанием</p>
    </div>
    <div class="content">
        <div class="menu-grid">
            <div class="menu-card"><a href="students.php"><span>👥</span><span>Ученики</span></a></div>
            <div class="menu-card"><a href="grades.php"><span>📖</span><span>Оценки</span></a></div>
            <div class="menu-card"><a href="add_grade.php"><span>➕</span><span>Выставить оценку</span></a></div>
            <div class="menu-card"><a href="schedule.php"><span>📅</span><span>Расписание</span></a></div>
        </div>
        <footer>Школьная база данных • Глобальная версия</footer>
    </div>
</div>
</body>
</html>