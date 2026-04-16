<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spartan Portal | The National Engineering University</title>
    <meta name="description" content="Modern enrollment management for educational institutions">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/spartan_portal_php/css/style.css">
</head>
<body>
    <?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-content">
                <a href="/spartan_portal_php/" class="nav-brand">
                        <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="BSU" style="width: 36px; height: 36px; margin-right: 0.5rem; border-radius: 50%;">
                    <span class="nav-brand-text">Spartan Portal</span>
                </a>
                <div class="nav-actions">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php
                            $route = '/spartan_portal_php/dashboard/index.php';
                            if($_SESSION['role'] === 'admin') $route = '/spartan_portal_php/admin/index.php';
                            if($_SESSION['role'] === 'faculty') $route = '/spartan_portal_php/faculty/index.php';
                        ?>
                        <div style="font-size: 0.875rem; font-weight: 900; margin-right: 1rem; color: var(--text-slate-600); display: none;" id="nav-greeting">Hi, <?php echo htmlspecialchars($_SESSION['first_name']); ?></div>
                        <a href="<?php echo $route; ?>" class="btn-signin" style="background: var(--maroon); color: var(--white);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="/spartan_portal_php/auth/logout.php" class="btn-signin" style="background: transparent; border: 2px solid var(--maroon); color: var(--maroon);">
                            <span>Logout</span>
                        </a>
                        <style>
                            @media(min-width: 640px) { #nav-greeting { display: block !important; } }
                        </style>
                    <?php else: ?>
                        <a href="/spartan_portal_php/auth/login.php" class="btn-signin">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 18v3c0 .6.4 1 1 1h4v-3h3v-3h2l1.4-1.4a6.5 6.5 0 1 0-4-4Z"/>
                                <circle cx="16.5" cy="7.5" r=".5" fill="currentColor"/>
                            </svg>
                            <span>Sign In</span>
                        </a>
                        <a href="/spartan_portal_php/auth/register.php" class="btn-register">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <line x1="19" x2="19" y1="8" y2="14"/>
                                <line x1="22" x2="16" y1="11" y2="11"/>
                            </svg>
                            <span>Register</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
