<?php
session_start();
require_once '../includes/config.php';
redirectIfNotLoggedIn();

// Get unread messages
$messages = $pdo->query("SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 50")->fetchAll();

// Mark as read
if ($_POST['mark_read'] ?? false) {
    $stmt = $pdo->prepare("UPDATE contact_submissions SET is_read = 1 WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    header("Location: messages.php");
    exit;
}

// Delete message
if ($_GET['delete'] ?? false) {
    $stmt = $pdo->prepare("DELETE FROM contact_submissions WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: messages.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin</title>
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
        
        .header h1 {
            color: #333;
            margin-bottom: 2rem;
        }
        
        .message-items {
            display: grid;
            gap: 1rem;
        }
        
        .message-item {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #5a7c3c;
        }
        
        .message-item.unread {
            background: #f0f8ff;
            border-left-color: #ff9800;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        
        .message-meta h3 {
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .message-meta p {
            font-size: 0.9rem;
            color: #666;
        }
        
        .message-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-small-primary {
            background-color: #5a7c3c;
            color: white;
        }
        
        .btn-small-danger {
            background-color: #c0392b;
            color: white;
        }
        
        .message-content {
            color: #333;
            line-height: 1.6;
            margin-bottom: 1rem;
            padding: 1rem;
            background: #f9f7f4;
            border-radius: 4px;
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
            <a href="messages.php" class="active">Messages</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </aside>
        
        <main class="admin-main">
            <div class="header">
                <h1>Contact Messages</h1>
            </div>
            
            <div class="message-items">
                <?php foreach ($messages as $msg): ?>
                <div class="message-item <?php echo !$msg['is_read'] ? 'unread' : ''; ?>">
                    <div class="message-header">
                        <div class="message-meta">
                            <h3><?php echo htmlspecialchars($msg['name']); ?></h3>
                            <p><?php echo htmlspecialchars($msg['email']); ?></p>
                            <p><?php echo date('d.m.Y H:i', strtotime($msg['created_at'])); ?></p>
                        </div>
                        <div class="message-actions">
                            <?php if (!$msg['is_read']): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                <button type="submit" name="mark_read" value="1" class="btn btn-small-primary">Mark as Read</button>
                            </form>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-small-danger" onclick="return confirm('Delete?')">Delete</a>
                        </div>
                    </div>
                    
                    <?php if ($msg['subject']): ?>
                    <p><strong>Subject:</strong> <?php echo htmlspecialchars($msg['subject']); ?></p>
                    <?php endif; ?>
                    
                    <div class="message-content">
                        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                    </div>
                    
                    <?php if ($msg['phone']): ?>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($msg['phone']); ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</body>
</html>
