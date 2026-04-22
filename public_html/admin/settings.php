<?php
session_start();
require_once '../includes/config.php';
redirectIfNotLoggedIn();

// Create column names
$siteName = '';
$siteDescription = '';
$contactEmail = '';
$contactPhone = '';

// Get current settings
$settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();
if ($settings) {
    $siteName = $settings['site_name'];
    $siteDescription = $settings['site_description'];
    $contactEmail = $settings['contact_email'];
    $contactPhone = $settings['contact_phone'];
}

// Update settings
if ($_POST['update'] ?? false) {
    $stmt = $pdo->prepare("
        UPDATE settings SET 
        site_name = ?, 
        site_description = ?, 
        contact_email = ?, 
        contact_phone = ? 
        LIMIT 1
    ");
    $stmt->execute([
        $_POST['site_name'] ?? '',
        $_POST['site_description'] ?? '',
        $_POST['contact_email'] ?? '',
        $_POST['contact_phone'] ?? ''
    ]);
    $success = "Settings updated successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f5f5f5;
        }
        
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        
        .admin-sidebar {
            background-color: #5a7c3c;
            color: white;
            padding: 2rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .admin-sidebar a {
            padding: 0.75rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            transition: background-color 0.3s;
        }
        
        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .admin-main {
            padding: 2rem;
        }
        
        .admin-main h1 {
            margin-bottom: 2rem;
            color: #333;
        }
        
        form {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e0ddd9;
            border-radius: 4px;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #5a7c3c;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .btn {
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        
        .btn-primary {
            background-color: #5a7c3c;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #4a6430;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <h2>Admin Panel</h2>
            <a href="dashboard.php">Dashboard</a>
            <a href="services.php">Services</a>
            <a href="pages.php">Pages</a>
            <a href="blog.php">Blog Posts</a>
            <a href="testimonials.php">Testimonials</a>
            <a href="messages.php">Messages</a>
            <a href="settings.php" class="active">Settings</a>
            <a href="logout.php">Logout</a>
        </aside>
        
        <main class="admin-main">
            <h1>Site Settings</h1>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="site_name">Site Name</label>
                    <input type="text" id="site_name" name="site_name" value="<?php echo htmlspecialchars($siteName); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="site_description">Site Description</label>
                    <textarea id="site_description" name="site_description" rows="3"><?php echo htmlspecialchars($siteDescription); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="contact_email">Contact Email</label>
                    <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($contactEmail); ?>">
                </div>
                
                <div class="form-group">
                    <label for="contact_phone">Contact Phone</label>
                    <input type="tel" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($contactPhone); ?>">
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="update" value="1" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
