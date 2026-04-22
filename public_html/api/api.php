<?php
require_once '../includes/config.php';

$action = $_GET['action'] ?? $_POST['action'] ?? null;
header('Content-Type: application/json');

try {
    switch ($action) {
        case 'get_services':
            $services = $pdo->query("SELECT * FROM services WHERE is_published = 1 ORDER BY `order`")->fetchAll(PDO::FETCH_ASSOC);
            jsonResponse(['success' => true, 'data' => $services]);
            break;
            
        case 'get_testimonials':
            $testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_published = 1 ORDER BY `order`")->fetchAll(PDO::FETCH_ASSOC);
            jsonResponse(['success' => true, 'data' => $testimonials]);
            break;
            
        case 'get_blog':
            $blog = $pdo->query("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
            jsonResponse(['success' => true, 'data' => $blog]);
            break;
            
        case 'get_gallery':
            $gallery = $pdo->query("SELECT * FROM gallery_images WHERE is_published = 1 ORDER BY `order`")->fetchAll(PDO::FETCH_ASSOC);
            jsonResponse(['success' => true, 'data' => $gallery]);
            break;
            
        case 'get_settings':
            $settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
            jsonResponse(['success' => true, 'data' => $settings]);
            break;
            
        case 'submit_contact':
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $subject = sanitize($_POST['subject'] ?? '');
            $message = sanitize($_POST['message'] ?? '');
            
            if (!$name || !$email || !$message) {
                jsonResponse(['success' => false, 'error' => 'Missing required fields'], 400);
            }
            
            $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            
            jsonResponse(['success' => true, 'message' => 'Message sent successfully']);
            break;
            
        default:
            jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
?>
