<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) {
    header("Location: /spartan_portal_php/auth/login.php");
    exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
if ($current_dir !== 'dashboard' && $current_dir !== 'spartan_portal_php') {
    $current_page = $current_dir;
} else if ($current_dir === 'dashboard' && $current_page === 'index.php') {
    $current_page = 'dashboard';
}

require_once __DIR__ . '/db.php';
$stmt_sidebar = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt_sidebar->execute([$_SESSION['user_id']]);
$user_sidebar = $stmt_sidebar->fetch();

$first_name = $user_sidebar['first_name'] ?? $_SESSION['first_name'] ?? 'Student';
$last_name = $user_sidebar['last_name'] ?? '';
$full_name = trim($first_name . ' ' . $last_name);
$role = $user_sidebar['role'] ?? $_SESSION['role'] ?? 'student';
$sr_code = $user_sidebar['sr_code'] ?? 'N/A';
$course = $user_sidebar['course'] ?? 'BS Information Technology';
$year_sem = ($user_sidebar['year_level'] ?? '3rd Year') . ' - ' . ($user_sidebar['current_semester'] ?? '1st Semester');
$photo = $user_sidebar['profile_photo'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($full_name) . '&background=800000&color=fff&bold=true';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Spartan Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/spartan_portal_php/css/style.css">
    <script>
        // Init Dark Mode
        if(localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-theme');
        }
    </script>
</head>
<body>
<div class="dashboard-layout">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-logo">
            <a href="/spartan_portal_php/" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none;">
                <div style="padding: 0.25rem;">
                    <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="BSU" style="width: 42px; height: 42px; border-radius: 50%;">
                </div>
                <div>
                    <div style="font-weight: 900; font-size: 1.125rem; color: var(--maroon); line-height: 1;">Spartan</div>
                    <div style="font-weight: 900; font-size: 0.75rem; color: var(--text-slate-600);">Portal</div>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <a href="/spartan_portal_php/dashboard/" class="sidebar-link <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                Dashboard
            </a>
            <a href="/spartan_portal_php/dashboard/schedules/index.php" class="sidebar-link <?php echo strpos($_SERVER['PHP_SELF'], 'dashboard/schedules') !== false ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/></svg>
                Class Schedule
            </a>
            <a href="/spartan_portal_php/dashboard/sis/index.php" class="sidebar-link <?php echo strpos($_SERVER['PHP_SELF'], 'dashboard/sis') !== false ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                Student Information
            </a>
            <div style="border-top: 1px solid var(--border-slate); margin: 0.5rem 0;"></div>
            <a href="/spartan_portal_php/dashboard/enrollment/" class="sidebar-link <?php echo $current_page == 'enrollment' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                Enrollment
            </a>
            <a href="/spartan_portal_php/dashboard/subjects/" class="sidebar-link <?php echo $current_page == 'subjects' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                Subjects
            </a>
            <a href="/spartan_portal_php/dashboard/finance/" class="sidebar-link <?php echo $current_page == 'finance' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Finance
            </a>
            <a href="/spartan_portal_php/dashboard/services/index.php" class="sidebar-link <?php echo $current_page == 'services' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Services
            </a>
            
            <a href="/spartan_portal_php/dashboard/id_card/index.php" class="sidebar-link <?php echo strpos($_SERVER['PHP_SELF'], 'id_card') !== false ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2z"/><path d="M16 8h-2"/><path d="M16 12h-2"/><path d="M16 16h-2"/><circle cx="9" cy="11" r="2"/><path d="M12 17c0-1.5-1.5-3-3-3S6 15.5 6 17"/></svg>
                Digital ID
            </a>

            <div style="border-top: 1px solid var(--border-slate); margin: 0.5rem 0;"></div>
            <a href="/spartan_portal_php/dashboard/settings/" class="sidebar-link <?php echo $current_page == 'settings' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                Account
            </a>
        </nav>

        <div class="sidebar-footer" style="padding: 1.5rem 1rem;">
            <div style="display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 1.5rem;">
                <img src="<?php echo htmlspecialchars($photo); ?>" alt="Profile Photo" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border-slate); margin-bottom: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                
                <p style="font-size: 0.95rem; font-weight: 900; color: var(--text-slate-900); margin: 0 0 0.25rem 0; line-height: 1.2;"><?php echo htmlspecialchars($full_name); ?></p>
                <p style="font-size: 0.7rem; font-weight: 700; color: var(--maroon); margin: 0 0 0.5rem 0; font-family: monospace; letter-spacing: 0.5px;"><?php echo htmlspecialchars($sr_code); ?></p>
                
                <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-600); margin: 0 0 0.25rem 0; line-height: 1.3;"><?php echo htmlspecialchars($course); ?></p>
                <p style="font-size: 0.7rem; font-weight: 500; color: var(--text-slate-500); text-transform: uppercase; letter-spacing: 0.5px; margin: 0;"><?php echo htmlspecialchars($year_sem); ?></p>
            </div>
            
            <a href="/spartan_portal_php/auth/logout.php" class="btn-register" style="display: flex; justify-content: center; align-items: center; gap: 0.5rem; text-decoration: none; padding: 0.75rem; font-size: 0.8rem; border-radius: 0.75rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                Secure Logout
            </a>
        </div>
    </div>

    <!-- Main Content wrapper -->
    <div class="main-content">
        <!-- Topbar has been deprecated and structurally nullified by user request -->

        <script>
            function toggleTheme() {
                var doc = document.documentElement;
                if(doc.classList.contains('dark-theme')){
                    doc.classList.remove('dark-theme');
                    localStorage.setItem('theme', 'light');
                } else {
                    doc.classList.add('dark-theme');
                    localStorage.setItem('theme', 'dark');
                }
            }
        </script>
