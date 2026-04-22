<?php
session_start();
require_once '../includes/config.php';
redirectIfNotLoggedIn();

$pages = $pdo->query("SELECT * FROM pages ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pages - Admin</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background-color: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        header { background: #5a7c3c; color: white; padding: 1rem 0; margin-bottom: 2rem; }
        .btn { background: #5a7c3c; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pages</h1>
        <a href="/admin/dashboard.php" class="btn">← Back to Dashboard</a>
        <p style="margin-top: 2rem;">Pages management coming soon. Use the dashboard for now.</p>
    </div>
</body>
</html>
