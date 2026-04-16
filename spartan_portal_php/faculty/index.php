<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) {
    header("Location: /spartan_portal_php/auth/login.php");
    exit;
}
$first_name = $_SESSION['first_name'] ?? 'Faculty';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard | Spartan Portal</title>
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
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Welcome, Prof. <?php echo htmlspecialchars($first_name); ?></h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Manage your classes, grades, and academic responsibilities</p>
    </div>

    <!-- Stats Grid -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="dash-stat bg-indigo-100 delay-1"><div style="font-size: 1.875rem; margin-bottom: 0.5rem;">📚</div><p style="color: var(--text-slate-600); font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0;">Teaching Subjects</p><p style="font-size: 1.5rem; font-weight: 900; margin: 0.5rem 0 0 0;">4</p></div>
        <div class="dash-stat bg-purple-100 delay-2"><div style="font-size: 1.875rem; margin-bottom: 0.5rem;">👥</div><p style="color: var(--text-slate-600); font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0;">Total Students</p><p style="font-size: 1.5rem; font-weight: 900; margin: 0.5rem 0 0 0;">142</p></div>
        <div class="dash-stat" style="background:#fce7f3; delay-3"><div style="font-size: 1.875rem; margin-bottom: 0.5rem;">✏️</div><p style="color: var(--text-slate-600); font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0;">Pending Grades</p><p style="font-size: 1.5rem; font-weight: 900; margin: 0.5rem 0 0 0;">23</p></div>
        <div class="dash-stat bg-blue-100 delay-4"><div style="font-size: 1.875rem; margin-bottom: 0.5rem;">⏰</div><p style="color: var(--text-slate-600); font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0;">Classes Today</p><p style="font-size: 1.5rem; font-weight: 900; margin: 0.5rem 0 0 0;">3</p></div>
    </div>

    <!-- My Classes -->
    <div class="dash-card" style="margin-bottom: 3rem;">
        <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">My Classes</h2>
        <div class="form-grid-2">
            <?php
            $myClasses = [
                ['code'=>'CS101', 'name'=>'Introduction to Programming', 'students'=>35, 'section'=>'A', 'time'=>'MWF 10:00-11:30'],
                ['code'=>'CS102', 'name'=>'Data Structures', 'students'=>32, 'section'=>'B', 'time'=>'TTh 14:00-15:30'],
                ['code'=>'CS201', 'name'=>'Web Development', 'students'=>28, 'section'=>'C', 'time'=>'MWF 13:00-14:30'],
                ['code'=>'CS202', 'name'=>'Database Systems', 'students'=>30, 'section'=>'A', 'time'=>'TTh 16:00-17:30']
            ];
            foreach($myClasses as $cls):
            ?>
            <div style="border: 2px solid var(--border-slate); border-radius: 0.5rem; padding: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div>
                        <p style="font-size: 0.875rem; font-weight: 900; color: #2563eb; margin:0;"><?php echo $cls['code']; ?></p>
                        <h3 style="font-size: 1.125rem; font-weight: 900; margin: 0.25rem 0 0 0;"><?php echo $cls['name']; ?></h3>
                    </div>
                    <span style="background: #dbeafe; color: #1d4ed8; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; font-weight: 900;">Section <?php echo $cls['section']; ?></span>
                </div>
                <div style="font-size: 0.875rem; color: var(--text-slate-600); margin-bottom: 1rem;">
                    <p style="margin: 0 0 0.5rem 0;">📅 <?php echo $cls['time']; ?></p>
                    <p style="margin: 0;">👥 <?php echo $cls['students']; ?> students</p>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button class="form-submit" style="margin:0; padding: 0.5rem; font-size: 0.75rem; flex: 1;">View Students</button>
                    <button class="form-submit" style="margin:0; padding: 0.5rem; font-size: 0.75rem; flex: 1; background: var(--border-slate); color: var(--text-slate-900);">Enter Grades</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
</body>
</html>
