<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

// Fetch stats
$programs_count = $pdo->query("SELECT COUNT(*) FROM programs")->fetchColumn();
$messages_count = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$latest_messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - أكاديمية سبارك</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background-color: #3A4753;
            color: white;
            height: 100vh;
            padding: 2rem 0;
            position: fixed;
            right: 0;
        }

        .sidebar h2 {
            text-align: center;
            color: #F28E63;
            margin-bottom: 2rem;
        }

        .sidebar a {
            display: block;
            padding: 1rem 2rem;
            color: #cbd5e1;
            text-decoration: none;
            transition: background 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #4B5C6B;
            color: white;
            border-right: 4px solid #F28E63;
        }

        .main-content {
            margin-right: 250px;
            padding: 2rem;
            width: calc(100% - 250px);
            box-sizing: border-box;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            color: #1e293b;
            margin: 0;
        }

        .header .logout {
            background-color: #dc2626;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #64748b;
            margin-top: 0;
            font-size: 1.1rem;
        }

        .stat-card .value {
            font-size: 2.5rem;
            font-weight: bold;
            color: #0f172a;
        }

        .card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            margin-top: 0;
            color: #1e293b;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 1rem;
            text-align: right;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            color: #64748b;
            font-weight: normal;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>
            <img src="../assets/img/logo.png" alt="سبارك" style="height: 50px; display: block; margin: 0 auto 10px;">
            أكاديمية سبارك
        </h2>
        <a href="index.php" class="active">الرئيسية</a>
        <a href="admins.php">مدراء النظام</a>
        <a href="programs.php">البرامج الرياضية</a>
        <a href="messages.php">الرسائل (<?= $messages_count ?>)</a>
        <a href="settings.php">إعدادات الموقع</a>
        <a href="coaches.php">فريق التدريب</a>
        <a href="featured.php">المتميزون</a>
    </div>
    <div class="main-content">
        <div class="header">
            <h1>نظرة عامة</h1>
            <a href="logout.php" class="logout">تسجيل الخروج</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>إجمالي البرامج</h3>
                <div class="value">
                    <?= $programs_count ?>
                </div>
            </div>
            <div class="stat-card">
                <h3>الرسائل الواردة</h3>
                <div class="value">
                    <?= $messages_count ?>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>أحدث الرسائل</h3>
            <?php if (count($latest_messages) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>رقم الجوال</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($latest_messages as $msg): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($msg['name']) ?>
                                </td>
                                <td><a href="https://wa.me/<?= htmlspecialchars($msg['phone']) ?>" target="_blank">
                                        <?= htmlspecialchars($msg['phone']) ?>
                                    </a></td>
                                <td>
                                    <?= date('Y-m-d H:i', strtotime($msg['created_at'])) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>لا توجد رسائل جديدة.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>