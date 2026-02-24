<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO programs (title, description, price) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['title'], $_POST['description'], $_POST['price']]);
    } elseif (isset($_POST['edit'])) {
        $stmt = $pdo->prepare("UPDATE programs SET title=?, description=?, price=? WHERE id=?");
        $stmt->execute([$_POST['title'], $_POST['description'], $_POST['price'], $_POST['id']]);
    }
    header("Location: programs.php");
    exit;
}
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM programs WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: programs.php");
    exit;
}

$programs = $pdo->query("SELECT * FROM programs ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة البرامج - سبارك</title>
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

        .btn {
            padding: .5rem 1rem;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-family: 'Tajawal', sans-serif;
        }

        .btn-primary {
            background-color: #fb8500;
        }

        .btn-danger {
            background-color: #dc2626;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: .5rem;
        }

        input,
        textarea {
            width: 100%;
            padding: .5rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: 'Tajawal', sans-serif;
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
        <a href="programs.php" class="active">البرامج الرياضية</a>
        <a href="messages.php">الرسائل</a>
        <a href="settings.php">إعدادات الموقع</a>
        <a href="coaches.php">فريق التدريب</a>
        <a href="featured.php">المتميزون</a>
    </div>
    <div class="main-content">
        <div class="header">
            <h1>إدارة البرامج</h1>
        </div>

        <div class="card">
            <h3>إضافة برنامج جديد</h3>
            <form method="POST">
                <div class="form-group">
                    <label>عنوان البرنامج</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>الوصف</label>
                    <textarea name="description" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>السعر</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <button type="submit" name="add" class="btn btn-primary">حفظ البرنامج</button>
            </form>
        </div>

        <div class="card">
            <h3>البرامج الحالية</h3>
            <table>
                <thead>
                    <tr>
                        <th>العنوان</th>
                        <th>السعر</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($programs as $p): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($p['title']) ?>
                            </td>
                            <td>
                                <?= number_format($p['price'], 2) ?> ر.س
                            </td>
                            <td>
                                <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger"
                                    onclick="return confirm('هل أنت متأكد؟')">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>