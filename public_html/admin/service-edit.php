<?php
session_start();
require_once '../includes/config.php';
redirectIfNotLoggedIn();

$id = $_GET['id'] ?? null;
$service = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();
}

if ($_POST['save'] ?? false) {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $detailed_description = $_POST['detailed_description'] ?? '';
    $order = $_POST['order'] ?? 0;
    $is_published = ($_POST['is_published'] ?? false) ? 1 : 0;
    
    if ($id) {
        $stmt = $pdo->prepare("
            UPDATE services SET 
            title = ?, 
            description = ?, 
            detailed_description = ?,
            `order` = ?,
            is_published = ?
            WHERE id = ?
        ");
        $stmt->execute([$title, $description, $detailed_description, $order, $is_published, $id]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO services (title, description, detailed_description, `order`, is_published) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $description, $detailed_description, $order, $is_published]);
        $id = $pdo->lastInsertId();
    }
    
    header("Location: services.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Edit' : 'Add'; ?> Service - Admin</title>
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
        
        .form-page {
            min-height: 100vh;
            padding: 2rem;
        }
        
        .back-link {
            color: #5a7c3c;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 2rem;
            display: inline-block;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        h1 {
            margin-bottom: 2rem;
            color: #333;
        }
        
        form {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 800px;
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
            font-size: 1rem;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #5a7c3c;
            box-shadow: 0 0 0 3px rgba(90, 124, 60, 0.1);
        }
        
        .form-group input[type="checkbox"] {
            width: auto;
            margin-right: 0.5rem;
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
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-save {
            background-color: #5a7c3c;
            color: white;
        }
        
        .btn-save:hover {
            background-color: #4a6430;
        }
        
        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-cancel:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="form-page">
        <a href="services.php" class="back-link">← Back to Services</a>
        
        <h1><?php echo $id ? 'Edit Service' : 'Add New Service'; ?></h1>
        
        <form method="POST">
            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($service['title'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="3" required><?php echo htmlspecialchars($service['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="detailed_description">Detailed Description</label>
                <textarea id="detailed_description" name="detailed_description" rows="5"><?php echo htmlspecialchars($service['detailed_description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="order">Order</label>
                <input type="number" id="order" name="order" value="<?php echo htmlspecialchars($service['order'] ?? 0); ?>">
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_published" <?php echo ($service && $service['is_published']) ? 'checked' : ''; ?>>
                    Published
                </label>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="save" value="1" class="btn btn-save">Save Service</button>
                <a href="services.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
