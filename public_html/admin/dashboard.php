<?php
session_start();
require_once '../includes/config.php';
redirectIfNotLoggedIn();

// Get dashboard stats
$stats = [];

$services = $pdo->query("SELECT COUNT(*) as count FROM services WHERE is_published = 1")->fetch();
$stats['services'] = $services['count'];

$blog = $pdo->query("SELECT COUNT(*) as count FROM blog_posts WHERE is_published = 1")->fetch();
$stats['blog'] = $blog['count'];

$messages = $pdo->query("SELECT COUNT(*) as count FROM contact_submissions WHERE is_read = 0")->fetch();
$stats['unread_messages'] = $messages['count'];

$testimonials = $pdo->query("SELECT COUNT(*) as count FROM testimonials WHERE is_published = 1")->fetch();
$stats['testimonials'] = $testimonials['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sonnenhof</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f5f5f5;
            color: #333;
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
        
        .admin-sidebar h2 {
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .admin-sidebar a,
        .admin-sidebar button {
            padding: 0.75rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
            transition: background-color 0.3s;
        }
        
        .admin-sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .logout-btn {
            margin-top: auto;
            background-color: #c0392b !important;
        }
        
        .logout-btn:hover {
            background-color: #a93226 !important;
        }
        
        .admin-main {
            padding: 2rem;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .header h1 {
            font-size: 2rem;
        }
        
        .user-info {
            font-size: 0.9rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card h3 {
            color: #5a7c3c;
            margin-bottom: 1rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #d4af37;
        }
        
        @media (max-width: 768px) {
            .admin-container {
                grid-template-columns: 1fr;
            }
            
            .admin-sidebar {
                flex-direction: row;
                flex-wrap: wrap;
            }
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
            <a href="settings.php">Settings</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </aside>
        
        <main class="admin-main">
            <div class="header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    Logged in as: <strong><?php echo sanitize($_SESSION['username']); ?></strong>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Published Services</h3>
                    <div class="stat-number"><?php echo $stats['services']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Blog Posts</h3>
                    <div class="stat-number"><?php echo $stats['blog']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Testimonials</h3>
                    <div class="stat-number"><?php echo $stats['testimonials']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Unread Messages</h3>
                    <div class="stat-number"><?php echo $stats['unread_messages']; ?></div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
