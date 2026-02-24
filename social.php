<?php
require 'includes/db.php';

// Fetch settings
$settings_result = $pdo->query("SELECT * FROM settings")->fetchAll(PDO::FETCH_ASSOC);
$settings = [];
foreach ($settings_result as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حساباتنا على التواصل الاجتماعي -
        <?= htmlspecialchars($settings['site_name'] ?? 'أكاديمية سبارك الرياضية') ?>
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
    <style>
        body {
            background-color: var(--bg-light, #f8f9fa);
            background-image: linear-gradient(135deg, var(--bg-light, #f8f9fa) 0%, #e9ecef 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .social-container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            text-align: center;
            animation: fadeInUp 0.8s ease;
            position: relative;
            overflow: hidden;
        }

        .social-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--primary, #0056b3);
        }

        .social-logo {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        .social-logo img {
            max-width: 100%;
            height: auto;
        }

        .social-title {
            font-size: 1.6rem;
            color: var(--text-dark, #333);
            margin-bottom: 5px;
            font-weight: 800;
        }

        .social-subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .social-links-wrapper {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 12px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .social-btn i {
            font-size: 1.3rem;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            color: #fff;
            text-decoration: none;
        }

        /* ألوان الأزرار */
        .btn-twitter {
            background: #000000;
        }

        .btn-instagram {
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
        }

        .btn-youtube {
            background: #FF0000;
        }

        .btn-facebook {
            background: #1877f2;
        }

        .btn-snapchat {
            background: #fffc00;
            color: #000 !important;
        }

        .btn-tiktok {
            background: #000000;
        }

        .btn-website {
            background: var(--primary, #0056b3);
        }

        .btn-whatsapp {
            background: #25D366;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="social-container">
        <div class="social-logo">
            <img src="assets/img/logo.png" alt="<?= htmlspecialchars($settings['site_name'] ?? 'أكاديمية سبارك') ?>"
                onerror="this.style.display='none'">
        </div>
        <h1 class="social-title">
            <?= htmlspecialchars($settings['site_name'] ?? 'أكاديمية سبارك الرياضية') ?>
        </h1>
        <p class="social-subtitle">تواصل معنا وتابع أحدث أخبارنا</p>

        <div class="social-links-wrapper">
            <?php if (!empty($settings['contact_phone'])): ?>
                <?php
                $whatsapp_number = preg_replace('/[^0-9]/', '', $settings['contact_phone']);
                ?>
                <a href="https://wa.me/<?= $whatsapp_number ?>" target="_blank" class="social-btn btn-whatsapp">
                    <i class="fab fa-whatsapp"></i> تواصل عبر الواتساب
                </a>
            <?php endif; ?>

            <?php if (!empty($settings['social_twitter'])): ?>
                <a href="<?= htmlspecialchars($settings['social_twitter']) ?>" target="_blank"
                    class="social-btn btn-twitter">
                    <i class="fa-brands fa-x-twitter"></i> تابعنا على منصة X
                </a>
            <?php endif; ?>

            <?php if (!empty($settings['social_instagram'])): ?>
                <a href="<?= htmlspecialchars($settings['social_instagram']) ?>" target="_blank"
                    class="social-btn btn-instagram">
                    <i class="fab fa-instagram"></i> تابعنا على انستقرام
                </a>
            <?php endif; ?>

            <?php if (!empty($settings['social_youtube'])): ?>
                <a href="<?= htmlspecialchars($settings['social_youtube']) ?>" target="_blank"
                    class="social-btn btn-youtube">
                    <i class="fab fa-youtube"></i> قناتنا على يوتيوب
                </a>
            <?php endif; ?>

            <?php if (!empty($settings['social_facebook'])): ?>
                <a href="<?= htmlspecialchars($settings['social_facebook']) ?>" target="_blank"
                    class="social-btn btn-facebook">
                    <i class="fab fa-facebook-f"></i> صفحتنا على فيسبوك
                </a>
            <?php endif; ?>

            <?php if (!empty($settings['social_snapchat'])): ?>
                <a href="<?= htmlspecialchars($settings['social_snapchat']) ?>" target="_blank"
                    class="social-btn btn-snapchat">
                    <i class="fab fa-snapchat-ghost"></i> حسابنا على سناب شات
                </a>
            <?php endif; ?>

            <?php if (!empty($settings['social_tiktok'])): ?>
                <a href="<?= htmlspecialchars($settings['social_tiktok']) ?>" target="_blank" class="social-btn btn-tiktok">
                    <i class="fab fa-tiktok"></i> حسابنا على تيك توك
                </a>
            <?php endif; ?>

            <a href="index.php" class="social-btn btn-website">
                <i class="fas fa-globe"></i> زيارة الموقع الإلكتروني
            </a>
        </div>
    </div>

</body>

</html>