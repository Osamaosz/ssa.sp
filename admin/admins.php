<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

$error = '';
$success = '';

// Check total admins to prevent deleting the last one
$total_admins = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        // Check if username exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'اسم المستخدم موجود مسبقاً.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashed]);
            $success = 'تمت إضافة المدير بنجاح.';
        }
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['admin_id'];
        $username = trim($_POST['username']);
        $new_password = $_POST['new_password'];

        // Check username uniqueness (excluding current)
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = ? AND id != ?");
        $stmt->execute([$username, $id]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'اسم المستخدم مستخدم من قبل مدير آخر.';
        } else {
            if (!empty($new_password)) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admins SET username=?, password=? WHERE id=?");
                $stmt->execute([$username, $hashed, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE admins SET username=? WHERE id=?");
                $stmt->execute([$username, $id]);
            }
            $success = 'تم تحديث بيانات المدير بنجاح.';

            // If they changed their own password/username
            if ($id == $_SESSION['admin_id'] && !empty($new_password)) {
                session_destroy();
                header("Location: login.php?msg=relogin");
                exit;
            }
        }
    }
}

if (isset($_GET['delete'])) {
    if ($total_admins > 1) {
        $stmt = $pdo->prepare("DELETE FROM admins WHERE id=?");
        $stmt->execute([$_GET['delete']]);
        if ($_GET['delete'] == $_SESSION['admin_id']) {
            session_destroy();
            header("Location: login.php");
            exit;
        }
        header("Location: admins.php?success=deleted");
        exit;
    } else {
        header("Location: admins.php?error=last_admin");
        exit;
    }
}

if (isset($_GET['success']) && $_GET['success'] == 'deleted') {
    $success = 'تم حذف المدير بنجاح.';
}
if (isset($_GET['error']) && $_GET['error'] == 'last_admin') {
    $error = 'لا يمكن الحذف. يجب أن يتبقى مدير واحد على الأقل في النظام.';
}

$admins = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة مديري النظام - سبارك</title>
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
            font-size: 0.95rem;
        }

        .btn-primary {
            background-color: #F28E63;
        }

        .btn-danger {
            background-color: #dc2626;
        }

        .btn-secondary {
            background-color: #64748b;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: .5rem;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: .5rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: 'Tajawal', sans-serif;
            box-sizing: border-box;
        }

        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            padding: 2rem;
            border-radius: 12px;
            width: 400px;
            max-width: 90%;
        }

        .close-btn {
            color: #aaa;
            float: left;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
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
        <a href="admins.php" class="active">مدراء النظام</a>
        <a href="programs.php">البرامج الرياضية</a>
        <a href="messages.php">الرسائل</a>
        <a href="settings.php">إعدادات الموقع</a>
        <a href="coaches.php">فريق التدريب</a>
        <a href="featured.php">المتميزون</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>إدارة مديري النظام</h1>
            <button onclick="document.getElementById('addModal').style.display='flex'" class="btn btn-primary">+ إضافة
                مدير جديد</button>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= $error ?>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>اسم المستخدم</th>
                        <th>تاريخ الإضافة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($admin['username']) ?>
                                </strong>
                                <?php if ($admin['id'] == $_SESSION['admin_id']): ?>
                                    <span
                                        style="font-size: 0.8rem; background-color: #e2e8f0; padding: 2px 6px; border-radius: 4px; margin-right: 5px;">أنت
                                        (حسابك الحالي)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= date('Y-m-d H:i', strtotime($admin['created_at'])) ?>
                            </td>
                            <td>
                                <button
                                    onclick="openEditModal(<?= $admin['id'] ?>, '<?= htmlspecialchars($admin['username'], ENT_QUOTES) ?>')"
                                    class="btn btn-secondary">تعديل</button>
                                <?php if ($total_admins > 1): ?>
                                    <a href="?delete=<?= $admin['id'] ?>" class="btn btn-danger"
                                        onclick="return confirm('هل أنت متأكد من حذف هذا المدير نهائياً؟')">حذف</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
            <h2>إضافة مدير جديد</h2>
            <form method="POST">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" name="username" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" required autocomplete="new-password">
                </div>
                <button type="submit" name="add" class="btn btn-primary"
                    style="width: 100%; margin-top: 10px;">إضافة</button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
            <h2>تعديل بيانات المدير</h2>
            <form method="POST">
                <input type="hidden" name="admin_id" id="edit_id">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" name="username" id="edit_username" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>كلمة المرور الجديدة (اختياري)</label>
                    <input type="password" name="new_password" placeholder="اتركه فارغاً إذا لم ترغب بتغييرها"
                        autocomplete="new-password">
                    <small style="color: #64748b; margin-top: 5px; display: block;">ملاحظة: إذا قمت بتغيير كلمة مرور
                        حسابك الحالي سيتم تسجيل خروجك فوراً لإعادة الدخول.</small>
                </div>
                <button type="submit" name="edit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">حفظ
                    التغييرات</button>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, username) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_username').value = username;
            document.getElementById('editModal').style.display = 'flex';
        }

        // Close modals if clicking outside
        window.onclick = function (event) {
            if (event.target == document.getElementById('addModal')) {
                document.getElementById('addModal').style.display = "none";
            }
            if (event.target == document.getElementById('editModal')) {
                document.getElementById('editModal').style.display = "none";
            }
        }
    </script>
</body>

</html>