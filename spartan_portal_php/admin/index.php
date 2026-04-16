<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) {
    header("Location: /spartan_portal_php/auth/login.php");
    exit;
}
$first_name = $_SESSION['first_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | Spartan Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/spartan_portal_php/css/style.css">
    <style>
        body { padding-top: 5rem; }
        .navbar { background-color: var(--white) !important; border-bottom: 1px solid var(--border-slate); }
    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;">
    <div style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Administration Dashboard</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Manage the enrollment system and monitor all activities</p>
    </div>

    <!-- Main Stats -->
    <div class="form-grid-3" style="margin-bottom: 3rem;">
        <?php
        $stats = [
            ['label'=>'Total Students', 'value'=>'2,450', 'icon'=>'👥', 'bg'=>'bg-purple-100'],
            ['label'=>'Total Faculty', 'value'=>'125', 'icon'=>'🎓', 'bg'=>'bg-indigo-100'],
            ['label'=>'Active Courses', 'value'=>'48', 'icon'=>'📖', 'bg'=>'bg-cyan-100'],
            ['label'=>'Pending Enrollments', 'value'=>'156', 'icon'=>'⏳', 'bg'=>'bg-orange-100'],
            ['label'=>'Total Revenue', 'value'=>'₱12.5M', 'icon'=>'💵', 'bg'=>'bg-emerald-100'],
            ['label'=>'System Health', 'value'=>'99.8%', 'icon'=>'⚡', 'bg'=>'bg-lime-100'],
        ];
        foreach($stats as $idx => $s):
        ?>
        <div class="dash-stat <?php echo $s['bg']; ?> delay-<?php echo ($idx%5)+1; ?>">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: var(--text-slate-600); font-size: 0.875rem; font-weight: 900; text-transform: uppercase; margin:0;"><?php echo $s['label']; ?></p>
                    <p style="font-size: 1.875rem; font-weight: 900; margin: 0.5rem 0 0 0;"><?php echo $s['value']; ?></p>
                </div>
                <div style="font-size: 2.25rem;"><?php echo $s['icon']; ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        
        <!-- Management Sections -->
        <div class="dash-card">
            <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Management Sections</h2>
            <div class="form-grid-2">
                <?php
                $sections = [
                    ['title'=>'Profile Requests', 'desc'=>'Review pending modifications', 'icon'=>'🛡️', 'route'=>'/spartan_portal_php/admin/requests.php'],
                    ['title'=>'Bulletin Board', 'desc'=>'Broadcast announcements to campus', 'icon'=>'📢', 'route'=>'/spartan_portal_php/admin/announcements.php'],
                    ['title'=>'User Management', 'desc'=>'Manage students, faculty & admin', 'icon'=>'👥', 'route'=>'#'],
                    ['title'=>'Enrollment System', 'desc'=>'Monitor enrollment activities', 'icon'=>'📝', 'route'=>'#'],
                    ['title'=>'Academic Programs', 'desc'=>'Courses, subjects & curriculum', 'icon'=>'📚', 'route'=>'#'],
                    ['title'=>'Finance Module', 'desc'=>'Payments, fees & scholarships', 'icon'=>'💳', 'route'=>'#'],
                    ['title'=>'Records Management', 'desc'=>'Grades, clearance & documents', 'icon'=>'📋', 'route'=>'#'],
                    ['title'=>'Reports & Analytics', 'desc'=>'System reports & statistics', 'icon'=>'📊', 'route'=>'#'],
                ];
                foreach($sections as $sec):
                ?>
                <a href="<?php echo $sec['route']; ?>" style="text-decoration: none; color: inherit; display: block; text-align: left; padding: 1rem; border: 2px solid var(--border-slate); border-radius: 0.5rem; background: var(--white); cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.borderColor='var(--maroon)'; this.style.backgroundColor='#fdf2f2';" onmouseout="this.style.borderColor='var(--border-slate)'; this.style.backgroundColor='var(--white)';">
                    <div style="font-size: 1.5rem; margin-bottom: 0.5rem;"><?php echo $sec['icon']; ?></div>
                    <p style="font-weight: 900; font-size: 1rem; margin:0;"><?php echo $sec['title']; ?></p>
                    <p style="font-size: 0.75rem; color: var(--text-slate-500); margin: 0.25rem 0 0 0;"><?php echo $sec['desc']; ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Recent Enrollments -->
        <div class="dash-card">
            <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Recent Enrollments</h2>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php
                $recent = [
                    ['student'=>'Alice Johnson', 'course'=>'Computer Science', 'date'=>'Today'],
                    ['student'=>'Bob Smith', 'course'=>'Engineering', 'date'=>'Today'],
                    ['student'=>'Carol White', 'course'=>'Business', 'date'=>'Yesterday'],
                    ['student'=>'David Brown', 'course'=>'Medicine', 'date'=>'Yesterday'],
                    ['student'=>'Eve Davis', 'course'=>'Law', 'date'=>'2 days ago'],
                ];
                foreach($recent as $r):
                ?>
                <div style="padding: 1rem; border: 1px solid var(--border-slate); border-radius: 0.5rem;">
                    <p style="font-size: 0.875rem; font-weight: 900; margin:0;"><?php echo $r['student']; ?></p>
                    <p style="font-size: 0.75rem; color: var(--text-slate-600); margin: 0.25rem 0 0 0;"><?php echo $r['course']; ?></p>
                    <p style="font-size: 0.6875rem; color: var(--text-slate-500); margin: 0.5rem 0 0 0;"><?php echo $r['date']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
</body>
</html>
