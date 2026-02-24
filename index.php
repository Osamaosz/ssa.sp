<?php
require 'includes/db.php';

// Fetch programs
$programs = $pdo->query("SELECT * FROM programs ORDER BY created_at ASC")->fetchAll();

// Fetch settings
$settings_result = $pdo->query("SELECT * FROM settings")->fetchAll(PDO::FETCH_ASSOC);
$settings = [];
foreach ($settings_result as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Fetch coaches
$coaches = $pdo->query("SELECT * FROM coaches ORDER BY created_at ASC")->fetchAll();

// Fetch featured members
$featured_members = $pdo->query("SELECT * FROM featured_members ORDER BY created_at ASC")->fetchAll();

// Handle form submission
$message_status = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_message'])) {
    $stmt = $pdo->prepare("INSERT INTO messages (name, phone, message) VALUES (?, ?, ?)");
    if ($stmt->execute([$_POST['name'], $_POST['phone'], $_POST['message']])) {
        $message_status = "تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.";
    } else {
        $message_status = "حدث خطأ أثناء الإرسال. يرجى المحاولة مرة أخرى.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['site_name'] ?? 'أكاديمية سبارك الرياضية') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>

<body>

    <!-- Header Navigation -->
    <header class="navbar hidden" id="navbar">
        <div class="container nav-content">
            <div class="logo">
                <img src="assets/img/logo.png" alt="شعار سبارك" class="brand-logo">
                سبارك<span>.</span>
            </div>
            <nav class="nav-links">
                <a href="#home">الرئيسية</a>
                <a href="#about">من نحن</a>
                <a href="#programs">البرامج</a>
                <?php if (count($coaches) > 0): ?>
                    <a href="#coaches">المدربون</a>
                <?php endif; ?>
                <?php if (count($featured_members) > 0): ?>
                    <a href="#featured">المتميزون</a>
                <?php endif; ?>
                <a href="#contact">تواصل معنا</a>
            </nav>
            <div class="hamburger">
                <span></span><span></span><span></span>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero section-reveal">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1 class="fade-in-up"><?= htmlspecialchars($settings['hero_title'] ?? 'اكتشف بطل المستقبل') ?></h1>
            <p class="fade-in-up delay-1">
                <?= htmlspecialchars($settings['hero_subtitle'] ?? 'نوفر أفضل البرامج التدريبية لتطوير المهارات الرياضية.') ?>
            </p>
            <a href="#programs" class="btn btn-primary fade-in-up delay-2">استكشف برامجنا</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section py-50 section-reveal">
        <div class="container">
            <div class="section-title text-center">
                <h2>من نحن</h2>
                <div class="underline"></div>
            </div>
            <div class="about-grid">
                <div class="about-text slide-in-left">
                    <h3>أكاديمية مبنية على الشغف والتطوير</h3>
                    <p><?= nl2br(htmlspecialchars($settings['about_text'] ?? '')) ?></p>
                </div>
                <div class="about-stats slide-in-right">
                    <div class="stat-box">
                        <span class="counter"><?= htmlspecialchars($settings['stat_coaches'] ?? '+20') ?></span>
                        <span><?= htmlspecialchars($setting_labels['stat_coaches'] ?? 'مدرب معتمد') ?></span>
                    </div>
                    <div class="stat-box">
                        <span class="counter"><?= htmlspecialchars($settings['stat_students'] ?? '+500') ?></span>
                        <span><?= htmlspecialchars($setting_labels['stat_students'] ?? 'متدرب نشط') ?></span>
                    </div>
                    <div class="stat-box">
                        <span class="counter"><?= htmlspecialchars($settings['stat_awards'] ?? '+35') ?></span>
                        <span><?= htmlspecialchars($setting_labels['stat_awards'] ?? 'بطولة محققة') ?></span>
                    </div>
                    <div class="stat-box">
                        <span class="counter"><?= htmlspecialchars($settings['stat_experience'] ?? '+10') ?></span>
                        <span><?= htmlspecialchars($setting_labels['stat_experience'] ?? 'سنوات خبرة') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="programs-section py-50 bg-light section-reveal">
        <div class="container">
            <div class="section-title text-center">
                <h2>برامجنا الرياضية</h2>
                <div class="underline"></div>
                <p>اختر البرنامج الذي يناسب أهدافك وطموحاتك</p>
            </div>

            <div class="programs-grid">
                <?php if (count($programs) > 0): ?>
                    <?php foreach ($programs as $index => $program): ?>
                        <div class="program-card fade-in-up delay-<?= ($index % 3) + 1 ?>">
                            <div class="card-img">
                                <div class="price-tag">
                                    <?= number_format($program['price']) ?> ر.س
                                </div>
                            </div>
                            <div class="card-content">
                                <h3>
                                    <?= htmlspecialchars($program['title']) ?>
                                </h3>
                                <p>
                                    <?= htmlspecialchars($program['description']) ?>
                                </p>
                                <a href="#contact" class="btn btn-outline"
                                    onclick="selectProgram('<?= htmlspecialchars($program['title']) ?>')">سجل الآن</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center" style="grid-column: 1/-1;">لا توجد برامج متاحة حالياً.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Coaches Section -->
    <?php if (count($coaches) > 0): ?>
        <section id="coaches" class="coaches-section py-50 section-reveal">
            <div class="container">
                <div class="section-title text-center">
                    <h2>فريق التدريب</h2>
                    <div class="underline"></div>
                    <p>تعرف على نخبة المدربين المعتمدين في أكاديمية سبارك</p>
                </div>
                <div class="programs-grid"> <!-- Reusing grid class for simplicity -->
                    <?php foreach ($coaches as $index => $coach): ?>
                        <div class="program-card fade-in-up delay-<?= ($index % 3) + 1 ?>"
                            style="text-align: center; padding-bottom: 2rem;">
                            <img src="assets/img/<?= htmlspecialchars($coach['image']) ?>"
                                alt="<?= htmlspecialchars($coach['name']) ?>"
                                style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 2rem auto 1rem; border: 4px solid var(--bg-light);">
                            <h3 style="color: var(--primary); margin-bottom: 0.5rem;"><?= htmlspecialchars($coach['name']) ?>
                            </h3>
                            <p style="color: var(--accent); font-weight: bold; margin: 0; height: auto;">
                                <?= htmlspecialchars($coach['role']) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Featured Members Section -->
    <?php if (count($featured_members) > 0): ?>
        <section id="featured" class="programs-section py-50 bg-light section-reveal">
            <div class="container">
                <div class="section-title text-center">
                    <h2>أعضاء متميزون</h2>
                    <div class="underline"></div>
                    <p>نفخر بإنجازات أبطال سبارك الصاعدين</p>
                </div>
                <div class="programs-grid">
                    <?php foreach ($featured_members as $index => $member): ?>
                        <div class="program-card fade-in-up delay-<?= ($index % 3) + 1 ?>">
                            <div class="card-content" style="text-align: center;">
                                <img src="assets/img/<?= htmlspecialchars($member['image']) ?>"
                                    alt="<?= htmlspecialchars($member['name']) ?>"
                                    style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin: 0 auto 1rem; border: 3px solid var(--primary); display: block;">
                                <h3><?= htmlspecialchars($member['name']) ?></h3>
                                <p
                                    style="font-size: 0.95rem; line-height: 1.6; color: var(--text-dark); opacity: 0.9; margin-top: 1rem;">
                                    <?= nl2br(htmlspecialchars($member['description'])) ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Contact Section -->
    <section id="contact" class="contact-section py-50 section-reveal">
        <div class="container">
            <div class="contact-card">
                <div class="contact-info">
                    <h2>لنبدأ رحلتك الرياضية!</h2>
                    <p>تواصل معنا للحصول على استشارة مجانية أو التسجيل في أحد برامجنا.</p>
                    <ul class="info-list">
                        <li>📍 <?= htmlspecialchars($settings['contact_address'] ?? '') ?></li>
                        <li>📞 <span dir="ltr"><?= htmlspecialchars($settings['contact_phone'] ?? '') ?></span></li>
                        <li>✉️ <?= htmlspecialchars($settings['contact_email'] ?? '') ?></li>
                    </ul>
                </div>
                <div class="contact-form">
                    <?php if ($message_status): ?>
                        <div
                            class="alert <?= strpos($message_status, 'بنجاح') !== false ? 'alert-success' : 'alert-error' ?>">
                            <?= $message_status ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="#contact">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="الاسم الكامل" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="phone" placeholder="رقم الجوال (للرد عبر الواتساب)" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" id="messageBox" rows="4" placeholder="كيف يمكننا مساعدتك؟"
                                required></textarea>
                        </div>
                        <button type="submit" name="submit_message" class="btn btn-primary w-100">إرسال الرسالة</button>
                    </form>
                </div>
            </div>

            <?php if (!empty($settings['contact_map'])): ?>
                <div class="map-container"
                    style="margin-top: 3rem; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <?= $settings['contact_map'] ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="logo">
                    <img src="assets/img/logo.png" alt="شعار سبارك" class="brand-logo footer-logo">
                    سبارك<span>.</span>
                </div>
                <p>&copy;
                    <?= date('Y') ?> <?= htmlspecialchars($settings['site_name'] ?? 'أكاديمية سبارك الرياضية') ?>. جميع
                    الحقوق محفوظة.
                </p>
                <div class="social-links">
                    <?php if (!empty($settings['social_twitter']) && $settings['social_twitter'] !== '#'): ?>
                        <a href="<?= htmlspecialchars($settings['social_twitter']) ?>" target="_blank">تويتر (X)</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_instagram']) && $settings['social_instagram'] !== '#'): ?>
                        <a href="<?= htmlspecialchars($settings['social_instagram']) ?>" target="_blank">انستقرام</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_youtube']) && $settings['social_youtube'] !== '#'): ?>
                        <a href="<?= htmlspecialchars($settings['social_youtube']) ?>" target="_blank">يوتيوب</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_facebook']) && $settings['social_facebook'] !== '#'): ?>
                        <a href="<?= htmlspecialchars($settings['social_facebook']) ?>" target="_blank">فيسبوك</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_snapchat']) && $settings['social_snapchat'] !== '#'): ?>
                        <a href="<?= htmlspecialchars($settings['social_snapchat']) ?>" target="_blank">سناب شات</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_tiktok']) && $settings['social_tiktok'] !== '#'): ?>
                        <a href="<?= htmlspecialchars($settings['social_tiktok']) ?>" target="_blank">تيك توك</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>

</html>