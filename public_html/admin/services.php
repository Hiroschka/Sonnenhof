<?php
session_start();
require_once '../includes/config.php';
redirectIfNotLoggedIn();

$services = $pdo->query("SELECT * FROM services ORDER BY `order` ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Admin</title>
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
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .header h1 {
            color: #333;
        }
        
        .btn-add {
            background-color: #5a7c3c;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-add:hover {
            background-color: #4a6430;
        }
        
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        th {
            background-color: #f9f7f4;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #e0ddd9;
        }
        
        td {
            padding: 1rem;
            border-bottom: 1px solid #e0ddd9;
        }
        
        .actions {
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
        
        .btn-edit {
            background-color: #5a7c3c;
            color: white;
        }
        
        .btn-delete {
            background-color: #c0392b;
            color: white;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <h2>Admin Panel</h2>
            <a href="dashboard.php">Dashboard</a>
            <a href="services.php" class="active">Services</a>
            <a href="pages.php">Pages</a>
            <a href="blog.php">Blog Posts</a>
            <a href="testimonials.php">Testimonials</a>
            <a href="messages.php">Messages</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </aside>
        
        <main class="admin-main">
            <div class="header">
                <h1>Services</h1>
                <a href="service-edit.php" class="btn-add">+ Add Service</a>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($service['title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($service['description'], 0, 40)); ?>...</td>
                        <td><?php echo $service['is_published'] ? '✓' : '✗'; ?></td>
                        <td class="actions">
                            <a href="service-edit.php?id=<?php echo $service['id']; ?>" class="btn btn-edit">Edit</a>
                            <a href="service-delete.php?id=<?php echo $service['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
