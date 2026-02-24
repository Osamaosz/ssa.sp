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
        $stmt = $pdo->prepare("INSERT INTO coaches (name, role) VALUES (?, ?)");
        $stmt->execute([$_POST['name'], $_POST['role']]);
    } elseif (isset($_POST['edit'])) {
        $stmt = $pdo->prepare("UPDATE coaches SET name=?, role=? WHERE id=?");
        $stmt->execute([$_POST['name'], $_POST['role'], $_POST['id']]);
    }
    header("Location: coaches.php");
    exit;
}
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM coaches WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: coaches.php");
    exit;
}

$coaches = $pdo->query("SELECT * FROM coaches ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>فريق التدريب - سبارك</title>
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
            background-color: #F28E63;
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
        <a href="programs.php">البرامج الرياضية</a>
        <a href="messages.php">الرسائل</a>
        <a href="settings.php">إعدادات الموقع</a>
        <a href="coaches.php" class="active">فريق التدريب</a>
        <a href="featured.php">المتميزون</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>إدارة المدربين</h1>
        </div>

        <div class="card">
            <h3>إضافة مدرب جديد</h3>
            <form method="POST">
                <div class="form-group">
                    <label>الاسم التسويقي للمدرب</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>المسمى الوظيفي / الاختصاص</label>
                    <input type="text" name="role" required>
                </div>
                <!-- Image upload is simplified for now -->
                <button type="submit" name="add" class="btn btn-primary">حفظ المدرب</button>
            </form>
        </div>

        <div class="card">
            <h3>قائمة المدربين</h3>
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>الاختصاص</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($coaches as $c): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($c['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($c['role']) ?>
                            </td>
                            <td>
                                <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger"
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