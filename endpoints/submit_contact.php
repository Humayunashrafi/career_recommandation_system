<?php
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        header("Location: ../contact.php?error=1");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        
        header("Location: ../contact.php?success=1");
        exit;
    } catch (Exception $e) {
        header("Location: ../contact.php?error=1");
        exit;
    }
} else {
    header("Location: ../contact.php");
    exit;
}
?>
