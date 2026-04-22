<?php
session_start();
require_once '../includes/config.php';
redirectIfNotLoggedIn();

if ($_GET['id'] ?? false) {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: services.php");
exit;
?>
