<?php
/**
 * Sonnenhof CMS - Database Initialization Script
 * Run this once to set up your complete database
 */

session_start();

// Database Configuration (update these if different)
$dbConfig = [
    'host' => 'localhost',
    'user' => 'root',
    'pass' => '',
    'name' => 'sonnenhof_cms'
];

// Security: Require confirmation parameter
if (($_GET['init'] ?? null) !== 'confirmed') {
    $tokenRequired = md5('sonnenhof_init_2026');
    echo <<<HTML
    <!DOCTYPE html>
    <html lang="de">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sonnenhof CMS - Initialisierung</title>
        <style>
            body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: linear-gradient(135deg, #5a7c3c 0%, #4a6430 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
            .container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); max-width: 500px; }
            h1 { color: #5a7c3c; margin-bottom: 1rem; }
            .info-box { background: #e7f3ff; border-left: 4px solid #004085; padding: 1rem; margin: 1rem 0; color: #004085; }
            .warning-box { background: #fff3cd; border-left: 4px solid #856404; padding: 1rem; margin: 1rem 0; color: #856404; }
            button { background: #5a7c3c; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; width: 100%; }
            button:hover { background: #4a6c2c; }
            code { background: #f0f0f0; padding: 0.2rem 0.5rem; border-radius: 3px; font-family: monospace; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🐴 Sonnenhof CMS Setup</h1>
            
            <div class="info-box">
                <strong>Willkommen!</strong><br>
                Dieses Script initialisiert Ihre Datenbank mit allen notwendigen Tabellen und dem Standard-Admin-Benutzer.
            </div>
            
            <div class="warning-box">
                <strong>⚠️ Wichtig:</strong><br>
                - Diese Operation sollte nur einmal ausgeführt werden<br>
                - Standard-Admin: <code>admin</code> / <code>admin123</code><br>
                - Passwort nach dem Setup ändern!
            </div>
            
            <form method="GET">
                <input type="hidden" name="init" value="confirmed">
                <button type="submit">Datenbank Initialisieren</button>
            </form>
        </div>
    </body>
    </html>
HTML;
    exit;
}

// Now do the initialization
try {
    // Connect to MySQL server
    $pdo = new PDO(
        "mysql:host={$dbConfig['host']}",
        $dbConfig['user'],
        $dbConfig['pass']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbConfig['name']}`");
    
    // Select database
    $pdo->exec("USE `{$dbConfig['name']}`");
    
    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Create services table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS services (
            id INT PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(200) NOT NULL,
            description TEXT NOT NULL,
            detailed_description LONGTEXT,
            icon VARCHAR(50),
            image_url VARCHAR(255),
            \`order\` INT DEFAULT 0,
            is_published BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    // Create testimonials table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS testimonials (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            role VARCHAR(100),
            content TEXT NOT NULL,
            image_url VARCHAR(255),
            \`order\` INT DEFAULT 0,
            is_published BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    // Create pages table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pages (
            id INT PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(200) NOT NULL,
            slug VARCHAR(200) UNIQUE NOT NULL,
            content LONGTEXT NOT NULL,
            description VARCHAR(255),
            hero_image VARCHAR(255),
            is_published BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    // Create blog_posts table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS blog_posts (
            id INT PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(200) NOT NULL,
            slug VARCHAR(200) UNIQUE NOT NULL,
            content LONGTEXT NOT NULL,
            excerpt TEXT,
            image_url VARCHAR(255),
            category VARCHAR(100),
            is_published BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    // Create gallery_images table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS gallery_images (
            id INT PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(200),
            image_url VARCHAR(255) NOT NULL,
            category VARCHAR(100),
            \`order\` INT DEFAULT 0,
            is_published BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Create contact_submissions table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_submissions (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            subject VARCHAR(200),
            message LONGTEXT NOT NULL,
            is_read BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Create settings table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            site_name VARCHAR(200),
            site_description TEXT,
            contact_email VARCHAR(100),
            contact_phone VARCHAR(20),
            address TEXT,
            latitude DECIMAL(10, 8),
            longitude DECIMAL(11, 8),
            logo_url VARCHAR(255),
            favicon_url VARCHAR(255),
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    $adminExists = $stmt->fetchColumn() > 0;
    
    if (!$adminExists) {
        // Insert admin user (password: admin123 - hashed with bcrypt)
        $adminPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)")
            ->execute(['admin', 'admin@sonnenhof.local', $adminPassword]);
    }
    
    // Insert default settings if empty
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM settings");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO settings (site_name, site_description) VALUES ('Sonnenhof Reittherapie', 'Professionelle Reittherapie in Ebersbach')");
    }
    
    $success = true;
} catch (PDOException $e) {
    $error = $e->getMessage();
    $success = false;
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sonnenhof CMS - Initialisierung</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: linear-gradient(135deg, #5a7c3c 0%, #4a6430 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); max-width: 600px; }
        h1 { margin-bottom: 1.5rem; }
        .success-box { background: #d4edda; border-left: 4px solid #155724; padding: 1rem; color: #155724; margin: 1rem 0; }
        .error-box { background: #f8d7da; border-left: 4px solid #721c24; padding: 1rem; color: #721c24; margin: 1rem 0; }
        .info-box { background: #e7f3ff; border-left: 4px solid #004085; padding: 1rem; color: #004085; margin: 1rem 0; }
        code { background: #f0f0f0; padding: 0.2rem 0.5rem; border-radius: 3px; font-family: monospace; }
        a { color: #5a7c3c; text-decoration: none; }
        a:hover { text-decoration: underline; }
        button { background: #5a7c3c; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        ul { margin: 1rem 0 1rem 2rem; }
        li { margin: 0.5rem 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🐴 Sonnenhof CMS - Initialisierung</h1>
        
        <?php if ($success): ?>
            <div class="success-box">
                <strong>✓ Erfolg!</strong> Ihre Datenbank wurde erfolgreich initialisiert.
            </div>
            
            <div class="info-box">
                <strong>Admin-Anmeldedaten:</strong><br>
                Benutzername: <code>admin</code><br>
                Passwort: <code>admin123</code>
            </div>
            
            <h3>Nächste Schritte:</h3>
            <ul>
                <li><a href="../admin/login.php">Zum Admin-Panel</a></li>
                <li><a href="../index.html">Zur Startseite</a></li>
            </ul>
            
            <div style="background: #fff3cd; border-left: 4px solid #856404; padding: 1rem; color: #856404; margin-top: 1rem;">
                <strong>⚠️ Wichtig:</strong> Ändern Sie Ihr Admin-Passwort nach dem Login!
            </div>
            
        <?php else: ?>
            <div class="error-box">
                <strong>✗ Fehler!</strong> Datenbank konnte nicht initialisiert werden.<br>
                <code><?php echo htmlspecialchars($error); ?></code>
            </div>
            
            <h3>Troubleshooting:</h3>
            <ul>
                <li>Stellen Sie sicher, dass MySQL läuft</li>
                <li>Überprüfen Sie Datenbankzugangsdaten in <code>includes/config.php</code></li>
                <li>Überprüfen Sie die Berechtigungen des MySQL-Benutzers</li>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>
