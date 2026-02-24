<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
require '../includes/db.php';

// Handle updating settings
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $pdo->prepare("UPDATE settings SET setting_value=? WHERE setting_key=?");
        $stmt->execute([$value, $key]);
    }
    header("Location: settings.php?success=1");
    exit;
}

// Fetch all settings
$settings_result = $pdo->query("SELECT * FROM settings")->fetchAll(PDO::FETCH_ASSOC);
$settings = [];
foreach ($settings_result as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$setting_labels = [
    'site_name' => 'اسم الموقع',
    'hero_title' => 'عنوان القسم الرئيسي',
    'hero_subtitle' => 'الوصف الفرعي بالقسم الرئيسي',
    'about_text' => 'نص "من نحن"',
    'contact_phone' => 'رقم هاتف التواصل',
    'contact_email' => 'البريد الإلكتروني',
    'contact_address' => 'العنوان الفعلي',
    'contact_map' => 'رابط خريطة جوجل (Iframe Embed)',
    'social_twitter' => 'رابط حساب منصة X (تويتر)',
    'social_instagram' => 'رابط حساب انستقرام',
    'social_youtube' => 'رابط قناة يوتيوب',
    'social_facebook' => 'رابط حساب فيسبوك',
    'social_snapchat' => 'رابط حساب سناب شات',
    'social_tiktok' => 'رابط حساب تيك توك',
    'stat_students' => 'إحصائية: عدد المتدربين',
    'stat_coaches' => 'إحصائية: المدربين المعتمدين',
    'stat_awards' => 'إحصائية: البطولات المحققة',
    'stat_experience' => 'إحصائية: سنوات الخبرة'
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إعدادات الموقع - سبارك</title>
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
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: .5rem;
            font-weight: bold;
            color: #475569;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: .75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: 'Tajawal', sans-serif;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .btn {
            padding: .75rem 1.5rem;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-family: 'Tajawal', sans-serif;
            font-weight: bold;
            font-size: 1rem;
        }

        .btn-primary {
            background-color: #F28E63;
        }

        .btn-primary:hover {
            background-color: #e07447;
        }

        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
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
        <a href="settings.php" class="active">إعدادات الموقع</a>
        <a href="coaches.php">فريق التدريب</a>
        <a href="featured.php">المتميزون</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>الإعدادات العامة لمحتوى الموقع</h1>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">تم حفظ الإعدادات بنجاح.</div>
        <?php endif; ?>

        <div class="card">
            <form method="POST">
                <?php foreach ($setting_labels as $key => $label): ?>
                    <div class="form-group">
                        <label><?= $label ?></label>
                        <?php if (strpos($key, 'text') !== false || strpos($key, 'subtitle') !== false || strpos($key, 'map') !== false): ?>
                            <textarea name="settings[<?= $key ?>]" rows="4"
                                required><?= htmlspecialchars($settings[$key] ?? '') ?></textarea>
                        <?php else: ?>
                            <input type="text" name="settings[<?= $key ?>]"
                                value="<?= htmlspecialchars($settings[$key] ?? '') ?>" required>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit" name="update_settings" class="btn btn-primary">حفظ جميع الإعدادات</button>
            </form>
        </div>
    </div>
</body>

</html>