<?php
// setup.php
$host = "localhost";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;port=3307;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create Database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS spark_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE spark_academy");

    // Table: admins
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Table: programs
    $pdo->exec("CREATE TABLE IF NOT EXISTS programs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        image VARCHAR(255) DEFAULT 'default.jpg',
        price DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Table: messages
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Table: settings
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(50) NOT NULL UNIQUE,
        setting_value TEXT NOT NULL
    )");

    // Table: coaches
    $pdo->exec("CREATE TABLE IF NOT EXISTS coaches (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        role VARCHAR(100) NOT NULL,
        image VARCHAR(255) DEFAULT 'default_coach.png',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Table: featured_members
    $pdo->exec("CREATE TABLE IF NOT EXISTS featured_members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT NOT NULL,
        image VARCHAR(255) DEFAULT 'default_featured.png',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Insert Default Admin (admin / admin123)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO admins (username, password) VALUES ('admin', '$hashed_password')");
    }

    // Insert Sample Programs
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM programs");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO programs (title, description, price) VALUES 
            ('كرة القدم (نخبة)', 'برنامج تدريبي متكامل لتطوير المهارات الأساسية والمتقدمة في كرة القدم وتأهيل اللاعبين للمنافسات.', 250.00),
            ('السباحة', 'تدريب على السباحة لجميع الأعمار المستويات، من المبتدئين وحتى الإتقان، بإشراف مدربين معتمدين.', 200.00),
            ('الفنون القتالية', 'حصص في التايكوندو والكاراتيه لتعزيز الثقة بالنفس واللياقة البدنية وقوة التحمل.', 150.00)");
    }

    // Insert Dummy Featured Member to make the section show up initially
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM featured_members");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO featured_members (name, description) VALUES 
            ('أحمد خالد', 'بطل الأكاديمية في السباحة لعام 2025 وحاصل على الميدالية الذهبية ببطولة الناشئين.')");
    }

    // Insert Default Settings
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM settings");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES 
            ('site_name', 'أكاديمية سبارك الرياضية'),
            ('hero_title', 'أطلق العنان لطاقتك'),
            ('hero_subtitle', 'انضم إلينا اليوم لاكتشاف قدراتك الرياضية وبناء مستقبل رياضي مشرق مع أفضل المدربين.'),
            ('about_text', 'في أكاديمية سبارك، نؤمن بأن كل طفل يحمل بداخله بطل. تأسست الأكاديمية لتوفير بيئة رياضية محفزة وآمنة، نركز فيها على بناء اللياقة البدنية والمهارات الفنية والقيم الرياضية مثل الانضباط والعمل الجماعي. يضم فريقنا نخبة من المدربين المعتمدين ذوي الخبرة الواسعة.'),
            ('contact_phone', '0500000000'),
            ('contact_email', 'info@sparkacademy.com'),
            ('contact_address', 'المملكة العربية السعودية، الرياض، حي الرياض'),
            ('contact_map', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3624.6366114170845!2d46.7214717!3d24.7118318!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03890d489399%3A0xba974d1c98e79fd5!2z2KfZhNix2YrYp9i2!5e0!3m2!1sar!2ssa!4v1700000000000!5m2!1sar!2ssa\" width=\"100%\" height=\"350\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>')");
    }

    // Insert Default Settings - Map specifically if settings exist but map doesn't
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = 'contact_map'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES 
            ('contact_map', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3624.6366114170845!2d46.7214717!3d24.7118318!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03890d489399%3A0xba974d1c98e79fd5!2z2KfZhNix2YrYp9i2!5e0!3m2!1sar!2ssa!4v1700000000000!5m2!1sar!2ssa\" width=\"100%\" height=\"350\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>')");
    }

    // Insert Default Settings - Social Media specifically if settings exist but social don't
    $social_networks = ['social_twitter' => '#', 'social_instagram' => '#', 'social_youtube' => '#'];
    foreach ($social_networks as $key => $val) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        if ($stmt->fetchColumn() == 0) {
            $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$val')");
        }
    }

    // Insert Default Settings - Statistics
    $stats = [
        'stat_students' => '+500',
        'stat_coaches' => '+20',
        'stat_awards' => '+35',
        'stat_experience' => '+10'
    ];
    foreach ($stats as $key => $val) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        if ($stmt->fetchColumn() == 0) {
            $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$val')");
        }
    }

    echo "<h1>Installation Successful!</h1>";
    echo "<p>Database 'spark_academy' and standard tables have been created.</p>";
    echo "<p>Admin User: <strong>admin</strong> | Password: <strong>admin123</strong></p>";
    echo "<br><a href='index.php'>Go to Landing Page</a> | <a href='admin/login.php'>Go to Control Panel</a>";

} catch (PDOException $e) {
    die("Installation failed: " . $e->getMessage());
}
?>