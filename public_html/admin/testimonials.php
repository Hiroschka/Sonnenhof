<?php
session_start();
require_once '../includes/config.php';
redirectIfNotLoggedIn();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = intval($_POST['id']);
    $pdo->prepare("DELETE FROM testimonials WHERE id = ?")->execute([$id]);
    header('Location: testimonials.php');
    exit;
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $id = intval($_POST['id'] ?? 0);
    $name = sanitize($_POST['name']);
    $role = sanitize($_POST['role']);
    $content = sanitize($_POST['content']);
    $image_url = sanitize($_POST['image_url']);
    $order = intval($_POST['order'] ?? 0);

    if ($id > 0) {
        // Update
        $pdo->prepare("UPDATE testimonials SET name=?, role=?, content=?, image_url=?, `order`=?, is_published=1 WHERE id=?")
            ->execute([$name, $role, $content, $image_url, $order, $id]);
        $message = "Testimonial aktualisiert!";
    } else {
        // Insert
        $pdo->prepare("INSERT INTO testimonials (name, role, content, image_url, `order`, is_published) VALUES (?, ?, ?, ?, ?, 1)")
            ->execute([$name, $role, $content, $image_url, $order]);
        $message = "Testimonial hinzugefügt!";
    }
}

$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY `order` ASC")->fetchAll();
$editId = intval($_GET['edit'] ?? 0);
$edit = null;
if ($editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$editId]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials - Admin</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background-color: #f5f5f5; }
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 2rem; }
        .admin-table th, .admin-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #ddd; }
        .admin-table th { background-color: #5a7c3c; color: white; }
        .admin-form { background: #f9f7f4; padding: 2rem; border-radius: 8px; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .form-group textarea { min-height: 120px; resize: vertical; }
        .btn { background-color: #5a7c3c; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none; display: inline-block; border: none; cursor: pointer; margin-right: 0.5rem; }
        .btn:hover { background-color: #4a6c2c; }
        .btn-secondary { background-color: #d4af37; color: #333; }
        .btn-secondary:hover { background-color: #c49d2e; }
        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #c82333; }
        .message { padding: 1rem; background-color: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 1rem; }
        .two-column { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .action-buttons { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        @media (max-width: 768px) {
            .two-column { grid-template-columns: 1fr; }
            .admin-table { font-size: 0.9rem; }
            .admin-header { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Testimonials verwalten</h1>
            <a href="dashboard.php" class="btn">← Zurück</a>
        </div>

        <?php if (isset($message)): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="admin-form">
            <h2><?php echo $edit ? 'Testimonial bearbeiten' : 'Neues Testimonial'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="save">
                <?php if ($edit): ?>
                    <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
                <?php endif; ?>

                <div class="two-column">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($edit['name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="role">Rolle/Position</label>
                        <input type="text" id="role" name="role" placeholder="z.B. Eltern, Betreuer" value="<?php echo htmlspecialchars($edit['role'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="content">Zitat/Aussage *</label>
                    <textarea id="content" name="content" required><?php echo htmlspecialchars($edit['content'] ?? ''); ?></textarea>
                </div>

                <div class="two-column">
                    <div class="form-group">
                        <label for="image_url">Bild URL</label>
                        <input type="url" id="image_url" name="image_url" placeholder="https://example.com/image.jpg" value="<?php echo htmlspecialchars($edit['image_url'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="order">Reihenfolge</label>
                        <input type="number" id="order" name="order" value="<?php echo (int)($edit['order'] ?? 0); ?>">
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn">Speichern</button>
                    <?php if ($edit): ?>
                        <a href="testimonials.php" class="btn btn-secondary">Abbrechen</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <h2>Testimonials (<?php echo count($testimonials); ?>)</h2>
        <?php if (empty($testimonials)): ?>
            <p style="color: #666;">Noch keine Testimonials. Erstellen Sie eins mit dem Formular oben!</p>
        <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Rolle</th>
                    <th>Zitat (Vorschau)</th>
                    <th>Reihenfolge</th>
                    <th>Aktionen</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testimonials as $t): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($t['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($t['role'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars(substr($t['content'], 0, 60)) . (strlen($t['content']) > 60 ? '...' : ''); ?></td>
                        <td><?php echo (int)$t['order']; ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="?edit=<?php echo $t['id']; ?>" class="btn btn-secondary">Bearbeiten</a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Wirklich löschen?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                                    <button type="submit" class="btn btn-danger">Löschen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
