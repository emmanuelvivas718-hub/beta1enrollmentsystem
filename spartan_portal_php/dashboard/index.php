<?php 
require_once '../includes/db.php';

$user_id = $_SESSION['user_id'];
$first_name = $_SESSION['first_name'] ?? 'Student';

// 1. Time-Aware Logic Engine
date_default_timezone_set('Asia/Manila');
$hour = date('H');
if ($hour >= 5 && $hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour >= 12 && $hour < 18) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}

// 2. Fetch Live Announcements
$stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5");
$announcements = $stmt->fetchAll();

// 3. Database Data Tracking (Schedules)
$sched_fetch = $pdo->prepare("SELECT * FROM schedules WHERE user_id = ? ORDER BY start_time ASC");
$sched_fetch->execute([$user_id]);
$schedules_raw = $sched_fetch->fetchAll();

// Compress schedules mapped rigidly to unique subject codes to estimate Enrolled Units
$unique_subjects = [];
foreach($schedules_raw as $s) {
    if(!isset($unique_subjects[$s['subject_code']])) {
        // We assume 3 units per generic class mapped for visual logic validation
        $unique_subjects[$s['subject_code']] = ['desc' => $s['description']];
    }
}
$total_units_sim = count($unique_subjects) * 3; 

// Global Dashboard Setup Hook
include '../includes/sidebar.php'; 
?>
<style>
    /* Premium Dashboard Architectural Animations */
    .premium-stat {
        position: relative; border-radius: 1.25rem; overflow: hidden; padding: 1.5rem 1.75rem; 
        color: white; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: default;
        box-shadow: 0 10px 20px -5px rgba(0,0,0,0.1);
    }
    .premium-stat::after {
        content: ''; position: absolute; inset: 0; pointer-events: none; opacity: 0.5; transition: opacity 0.3s;
        background-image: radial-gradient(circle at top right, rgba(255,255,255,0.25) 0%, transparent 60%); 
    }
    .premium-stat:hover {
        transform: translateY(-5px) scale(1.02);
    }
    .premium-stat:hover::after { opacity: 1; }
    
    .stat-blue { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
    .stat-slate { background: linear-gradient(135deg, #0f172a 0%, #334155 100%); border: 1px solid rgba(255,255,255,0.1); }
    .stat-maroon { background: linear-gradient(135deg, var(--maroon) 0%, #991b1b 100%); }
</style>

<main class="dashboard-container" style="animation: scale-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;">
    <div style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.25rem 0;"><?= $greeting ?>, <?php echo htmlspecialchars($first_name); ?>!</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Here's your live academic telemetry mapped for the active term.</p>
    </div>

    <!-- Live Data Mapped Main Content -->
    <!-- University Core Philosophy -->
    <div style="margin-bottom: 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        
        <!-- Left Tile: Mission -->
        <div class="dash-card" style="position: relative; border-top: 4px solid var(--maroon); text-align: center; padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: center; min-height: 250px; overflow: hidden; z-index: 1;">
            <!-- Watermark -->
            <div style="position: absolute; inset: 0; background-image: url('/spartan_portal_php/assets/images/Batangas_State_Logo.png'); background-repeat: no-repeat; background-position: center; background-size: 50%; opacity: 0.05; z-index: -1;"></div>
            
            <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0; color: var(--text-slate-900);">University Mission</h2>
            <p style="font-size: 0.95rem; color: var(--text-slate-700); line-height: 1.8; margin: 0; font-weight: 500;">
                A university committed to producing leaders by providing a 21st century learning environment through innovations in education, multidisciplinary research, and community and industry partnerships in order to nurture the spirit of nationhood, propel the national economy, and engage the world for sustainable development.
            </p>
        </div>

        <!-- Right Tile: Vision & Core Values -->
        <div class="dash-card" style="position: relative; border-top: 4px solid var(--maroon); text-align: center; padding: 3rem 2rem; display: flex; flex-direction: column; justify-content: space-between; min-height: 250px; overflow: hidden; z-index: 1;">
            <!-- Watermark -->
            <div style="position: absolute; inset: 0; background-image: url('/spartan_portal_php/assets/images/Batangas_State_Logo.png'); background-repeat: no-repeat; background-position: center; background-size: 50%; opacity: 0.05; z-index: -1;"></div>
            
            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0; color: var(--text-slate-900);">University Vision</h2>
                <p style="font-size: 0.95rem; color: var(--text-slate-700); line-height: 1.8; margin: 0; font-weight: 500;">
                    A premier national university that develops leaders in the global knowledge economy.
                </p>
            </div>

            <div>
                <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1rem 0; color: var(--text-slate-900);">Core Values</h2>
                <p style="font-size: 0.95rem; color: var(--text-slate-700); font-weight: 700; margin: 0; letter-spacing: 0.5px;">
                    &bull; Patriotism &bull; Service &bull; Integrity &bull; Resilience &bull; Excellence &bull; Faith
                </p>
            </div>
        </div>

    </div>

    <!-- Latest Announcements -->
    <div class="dash-card" style="margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">University Bulletin</h2>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            
            <!-- Security / Domain Notice -->
            <div style="padding: 1rem 1.5rem; background: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 0.5rem; margin-bottom: 0.5rem;">
                <div style="display: flex; gap: 0.75rem; align-items: center; margin-bottom: 0.25rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span style="font-weight: 900; color: #b45309; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px;">Official Notice</span>
                </div>
                <p style="margin: 0; font-size: 0.85rem; color: #92400e; font-weight: 500; line-height: 1.5;">
                    For security purposes, you must <strong style="color: #78350f;">not share or leak the university domain layout</strong> to external platforms. Keep your academic session credentials strictly confidential.
                </p>
            </div>

            <?php foreach($announcements as $ann): 
                $badge_bg = '#dbeafe'; $badge_color = '#1d4ed8'; $badge_txt = 'Information';
                if($ann['type'] === 'warning') { $badge_bg = '#fef08a'; $badge_color = '#a16207'; $badge_txt = 'Alert'; }
                if($ann['type'] === 'emergency') { $badge_bg = '#fee2e2'; $badge_color = '#dc2626'; $badge_txt = 'Emergency'; }
            ?>
                <div style="padding: 1rem; border: 1px solid var(--border-slate); border-radius: 0.5rem; transition: transform 0.2s ease;" onmouseover="this.style.transform='scale(1.02)';" onmouseout="this.style.transform='scale(1)';">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span style="font-size: 0.6rem; font-weight: 900; background: <?php echo $badge_bg; ?>; color: <?php echo $badge_color; ?>; padding: 0.2rem 0.4rem; border-radius: 0.2rem; text-transform: uppercase;"><?php echo $badge_txt; ?></span>
                        <span style="font-size: 0.75rem; color: var(--text-slate-500);"><?php echo date('M d, Y', strtotime($ann['created_at'])); ?></span>
                    </div>
                    <p style="font-size: 0.875rem; font-weight: 900; margin:0 0 0.25rem 0;"><?php echo htmlspecialchars($ann['title']); ?></p>
                    <p style="font-size: 0.75rem; color: var(--text-slate-600); margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo htmlspecialchars($ann['content']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>


    <!-- Live Glassmorphic Grid Stats (Moved Below Bulletin) -->
    <div class="form-grid-3" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
        
        <div class="premium-stat stat-blue delay-1" style="animation: scale-in 0.4s forwards; opacity:0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                <p style="font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0; opacity: 0.9; letter-spacing: 0.5px;">Enrolled Units</p>
                <div style="background: rgba(255,255,255,0.2); padding: 0.5rem; border-radius: 0.5rem; backdrop-filter: blur(4px);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
            </div>
            <p style="font-size: 2.5rem; font-weight: 900; margin: 0; line-height: 1;"><?= $total_units_sim ?></p>
        </div>

        <div class="premium-stat stat-slate delay-2" style="animation: scale-in 0.4s forwards; opacity:0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                <p style="font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0; opacity: 0.7; letter-spacing: 0.5px;">Account Status</p>
                <div style="background: rgba(255,255,255,0.1); padding: 0.5rem; border-radius: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                </div>
            </div>
            <p style="font-size: 1.5rem; font-weight: 900; margin: 0; line-height: 1; padding-top: 0.5rem; color: #34d399;">Active/Cleared</p>
            <p style="font-size: 0.65rem; color: #cbd5e1; margin: 0.25rem 0 0 0; text-transform: uppercase;">Zero Liabilities Pending</p>
        </div>

        <div class="premium-stat stat-maroon delay-3" style="animation: scale-in 0.4s forwards; opacity:0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                <p style="font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0; opacity: 0.9; letter-spacing: 0.5px;">Required Tasks</p>
                <div style="background: rgba(0,0,0,0.15); padding: 0.5rem; border-radius: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 11 3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </div>
            </div>
            <p style="font-size: 2.5rem; font-weight: 900; margin: 0; line-height: 1;">0</p>
        </div>

    </div>

    <!-- Quick Actions Array -->
    <style>
        .quick-action-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1.25rem;
            background: var(--bg-slate);
            border: 1px solid var(--border-slate);
            color: var(--text-slate-900);
            font-size: 0.85rem;
            border-radius: 0.75rem;
            text-decoration: none;
            font-weight: 900;
            text-transform: uppercase;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .quick-action-btn:hover, .quick-action-btn:active {
            background: var(--maroon);
            color: var(--white);
            border-color: var(--maroon);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(128, 0, 0, 0.2);
        }
    </style>
    <div class="form-grid-3" style="margin-top: 2rem;">
        <a href="/spartan_portal_php/dashboard/enrollment/index.php" class="quick-action-btn">
            Checkout Enrollment
        </a>
        <a href="/spartan_portal_php/dashboard/services/index.php" class="quick-action-btn">
            University Services
        </a>
        <a href="/spartan_portal_php/dashboard/records/index.php" class="quick-action-btn">
            Assess Academic History
        </a>
    </div>

</main>
</div> <!-- Close dashboard wrapper -->
</body>
</html>
