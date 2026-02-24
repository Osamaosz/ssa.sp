<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>الرسائل - سبارك</title>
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

        .card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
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

        tr:hover {
            background-color: #f1f5f9;
        }

        .msg-content {
            white-space: pre-wrap;
            font-size: 0.9rem;
            color: #475569;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>
            <img src="../assets/img/logo.png" alt="سبارك" style="height: 50px; display: block; margin: 0 auto 10px;">
            أكاديمية سبارك
        </h2>
        <a href="index.php">الرئيسية</a>
        <a href="admins.php">مدراء النظام</a>
        <a href="programs.php">البرامج الرياضية</a>
        <a href="messages.php" class="active">الرسائل</a>
        <a href="settings.php">إعدادات الموقع</a>
        <a href="coaches.php">فريق التدريب</a>
        <a href="featured.php">المتميزون</a>
    </div>
    <div class="main-content">
        <div class="header">
            <h1>رسائل الزوار</h1>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>رقم الجوال</th>
                        <th>الرسالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td style="width: 15%">
                                <?= htmlspecialchars($msg['name']) ?>
                            </td>
                            <td style="width: 15%"><a href="https://wa.me/<?= htmlspecialchars($msg['phone']) ?>"
                                    target="_blank" style="color: #25D366; text-decoration: none; font-weight: bold;">
                                    <?= htmlspecialchars($msg['phone']) ?>
                                </a></td>
                            <td class="msg-content">
                                <?= htmlspecialchars($msg['message']) ?>
                            </td>
                            <td style="width: 15%">
                                <?= date('Y-m-d H:i', strtotime($msg['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($messages) == 0): ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">لا توجد رسائل بعد...</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>