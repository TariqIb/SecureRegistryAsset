<?php
require 'config.php';

// Only logged in users can access
if (!isset($_SESSION['user_id'])) {
    die("Access Denied");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. CSRF Check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF Token Failure");
    }

    // 2. Role Check (Authorization)
    if ($_SESSION['role'] !== 'admin') {
        die("Unauthorized: Only Admins can delete records.");
    }

    $id = $_POST['id'];

    // 3. Prepared Statement
    $stmt = $pdo->prepare("DELETE FROM assets WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php?msg=deleted");
    exit;
}
?>
