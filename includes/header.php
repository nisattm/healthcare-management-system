<?php
// includes/header.php

// 1. Session Yönetimi: Her sayfada tekrar tekrar yazmamak için
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Veritabanı Bağlantısı: Dosya yolunu otomatik bulur (__DIR__ kullanıyoruz)
require_once __DIR__ . '/db.php'; 

// 3. Kullanıcı Bilgilerini Alalım (Giriş yapmış mı?)
$isLoggedIn = isset($_SESSION['user_id']);
$role       = $_SESSION['role'] ?? 'guest'; // patient, doctor, admin veya guest
$userName   = $_SESSION['name'] ?? 'Misafir';

// 4. Sayfa Başlığı: Sayfadan $pageTitle gelirse onu kullan, yoksa varsayılan
$title = isset($pageTitle) ? $pageTitle . ' - Healthcare System' : 'Healthcare Record System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="navbar">
    <a href="index.php" class="navbar-brand">HealthBase</a>

    <div class="navbar-right">
        <?php if ($isLoggedIn): ?>
            <span style="margin-right: 10px; font-weight:600; color:#333;">
                <?php echo htmlspecialchars($userName); ?> 
            </span>

            <?php 
                $dashboardLink = "#";
                if ($role === 'patient') $dashboardLink = 'patient_dashboard.php';
                elseif ($role === 'doctor') $dashboardLink = 'doctor_dashboard.php';
                elseif ($role === 'admin') $dashboardLink = 'admin_panel.php';
            ?>
            
            <?php if ($role !== 'admin'): ?>
                <a href="questions.php" class="nav-btn" style="border-color: #f59e0b; color: #b45309; background: #fffbeb;">
                    <?php echo ($role === 'doctor') ? 'Questions' : 'My Questions'; ?>
                </a>
            <?php endif; ?>

            <a class="nav-btn" href="#" onclick="if(history.length>1){history.back();}return false;">← Back</a>

            <a class="nav-btn logout" href="logout.php">Log out</a>

        <?php else: ?>
            <a class="nav-btn btn-primary" href="login.php">Login</a>
            <a class="nav-btn" href="register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">