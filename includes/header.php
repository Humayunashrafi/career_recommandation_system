<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerGuide | Find Your Perfect Career Path</title>
    <meta name="description" content="Based on your 10th & 12th marks, interests & skills, we suggest the perfect career for you.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            CareerGuide
        </a>
        <div class="hamburger">☰</div>
        <ul class="nav-links">
            <li><a href="http://localhost/career_recommandation_system/index.html" <?php echo $current_page == 'index.php' ? 'style="color: var(--primary-color);"' : ''; ?>>Home</a></li>
            <li><a href="http://localhost/career_recommandation_system/index.html#features">About</a></li>
            <li><a href="contact.php" <?php echo $current_page == 'contact.php' ? 'style="color: var(--primary-color);"' : ''; ?>>Contact</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="profile.php" <?php echo $current_page == 'profile.php' ? 'style="color: var(--primary-color);"' : ''; ?>>Profile</a></li>
                <li><a href="endpoints/auth.php?action=logout" class="btn btn-outline" style="padding: 5px 15px;">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" <?php echo $current_page == 'login.php' ? 'style="color: var(--primary-color);"' : ''; ?>>Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<main>
