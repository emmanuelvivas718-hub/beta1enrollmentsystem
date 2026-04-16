<?php
require_once '../../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$current_page = 'services';

// 1. Seed Grades Data if completely empty (Ensures UI works beautifully out of the box)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM grades WHERE user_id = ?");
$stmt->execute([$user_id]);
if ($stmt->fetchColumn() == 0) {
    $dummy_grades = "INSERT INTO grades (user_id, academic_year, semester, subject_code, description, units, final_grade, remarks) VALUES
    (?, '2024-2025', 'First Semester', 'CS 111', 'Computer Programming 1', 3, '1.25', 'PASSED'),
    (?, '2024-2025', 'First Semester', 'GE 1', 'Understanding the Self', 3, '1.50', 'PASSED'),
    (?, '2024-2025', 'First Semester', 'PE 1', 'Physical Fitness', 2, '1.00', 'PASSED'),
    (?, '2024-2025', 'First Semester', 'IT 111', 'Introduction to Computing', 3, '1.75', 'PASSED'),
    (?, '2024-2025', 'First Semester', 'MATH 111', 'College Algebra', 3, '2.00', 'PASSED')";
    $inject = $pdo->prepare($dummy_grades);
    $inject->execute([$user_id, $user_id, $user_id, $user_id, $user_id]);
}

// 2. Fetch User Profile for Document Generation
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 3. Extract distinct terms (Academic Year + Semester) available to this user logically
$terms = [];
$stmt = $pdo->prepare("
    SELECT DISTINCT academic_year, semester 
    FROM schedules WHERE user_id = ? 
    UNION 
    SELECT DISTINCT academic_year, semester 
    FROM grades WHERE user_id = ?
");
$stmt->execute([$user_id, $user_id]);
while($row = $stmt->fetch()) {
    $terms[] = $row;
}

// Default to the first available term if none selected securely without triggering strict mode warnings
$active_ay = $_GET['ay'] ?? (count($terms) > 0 ? $terms[0]['academic_year'] : '2024-2025');
$active_sem = $_GET['sem'] ?? (count($terms) > 0 ? $terms[0]['semester'] : 'First Semester');

// 4. Fetch specific payloads for the selected Term to bind directly into the Document Previewers
$stmt_sched = $pdo->prepare("SELECT * FROM schedules WHERE user_id = ? AND academic_year = ? AND semester = ? ORDER BY start_time ASC");
$stmt_sched->execute([$user_id, $active_ay, $active_sem]);
$active_schedules = $stmt_sched->fetchAll();

$stmt_grades = $pdo->prepare("SELECT * FROM grades WHERE user_id = ? AND academic_year = ? AND semester = ? ORDER BY subject_code ASC");
$stmt_grades->execute([$user_id, $active_ay, $active_sem]);
$active_grades = $stmt_grades->fetchAll();

?>
<style>
    /* Premium Architecture for Records Hub */
    .filter-bar { background: var(--white); padding: 0.75rem 1.5rem; border-radius: 100px; border: 1px solid var(--border-slate); margin-bottom: 2.5rem; display: flex; gap: 1.5rem; align-items: center; box-shadow: 0 4px 15px -3px rgba(0,0,0,0.05); }
    .filter-label { font-weight: 900; color: var(--text-slate-600); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; display: flex; align-items: center; gap: 0.5rem; }
    .custom-select-wrapper { position: relative; }
    .filter-select { appearance: none; background: var(--bg-slate); border: 1px solid var(--border-slate); color: var(--text-slate-900); padding: 0.6rem 2.5rem 0.6rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 700; cursor: pointer; transition: all 0.2s; outline: none; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02); }
    .filter-select:hover, .filter-select:focus { border-color: var(--maroon); box-shadow: 0 0 0 3px rgba(227, 24, 55, 0.1); }
    .select-chevron { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: var(--text-slate-500); pointer-events: none; }
    
    .doc-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; }
    
    /* Premium Interactive Document Cards */
    .premium-doc-card { position: relative; border-radius: 1.25rem; overflow: hidden; color: white; padding: 1.5rem 1.5rem; cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); display: flex; flex-direction: column; justify-content: space-between; min-height: 180px; }
    .premium-doc-card::after { content: ''; position: absolute; inset: 0; background-image: radial-gradient(circle at top right, rgba(255,255,255,0.2) 0%, transparent 60%); pointer-events: none; }
    .premium-doc-card:hover { transform: translateY(-8px) scale(1.02); box-shadow: 0 20px 35px -10px rgba(0,0,0,0.25); }
    
    .cor-card { background: linear-gradient(135deg, var(--maroon) 0%, #991b1b 100%); }
    .rog-card { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: 1px solid rgba(255,255,255,0.1); }
    .rog-card .accent { color: var(--gold); }
    
    .card-icon-wrapper { width: 48px; height: 48px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; border: 1px solid rgba(255,255,255,0.2); transition: transform 0.3s; }
    .premium-doc-card:hover .card-icon-wrapper { transform: scale(1.1) rotate(-5deg); }
    
    .card-title { font-size: 1.25rem; font-weight: 900; margin: 0 0 0.5rem 0; letter-spacing: -0.5px; line-height: 1.2; }
    .card-desc { font-size: 0.75rem; opacity: 0.8; margin: 0 0 1.25rem 0; line-height: 1.4; font-weight: 500; }
    
    .card-footer { display: flex; align-items: center; justify-content: space-between; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.25rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
    .card-pill { background: rgba(0,0,0,0.2); padding: 0.35rem 0.75rem; border-radius: 100px; display: inline-flex; align-items: center; gap: 0.5rem; }
    .card-action { display: flex; align-items: center; gap: 0.5rem; opacity: 0.9; transition: opacity 0.2s; }
    .premium-doc-card:hover .card-action { opacity: 1; transform: translateX(5px); }

    /* Elegant Document Print Overlay Modal */
    #doc-preview-modal { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(12px); z-index: 9999; overflow-y: auto; padding: 2rem; opacity: 0; animation: fadeIn 0.3s forwards; }
    @keyframes fadeIn { to { opacity: 1; } }
    
    .doc-paper { background: #ffffff; width: 100%; max-width: 850px; margin: 2rem auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); border-radius: 0.5rem; padding: 3.5rem; color: #000; font-family: 'Inter', sans-serif; position: relative; animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    @keyframes slideUp { from { transform: translateY(40px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    
    .doc-header-official { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px double #000; padding-bottom: 1.5rem; margin-bottom: 2rem; }
    .doc-header-text { text-align: center; flex: 1; }
    .doc-header-text h1 { font-size: 1.35rem; font-weight: 900; margin: 0; text-transform: uppercase; letter-spacing: 1px; color: #b91c1c; font-family: 'Times New Roman', Times, serif; } 
    .doc-header-text h2 { font-size: 0.85rem; font-weight: 900; margin: 0.25rem 0 0 0; text-transform: uppercase; letter-spacing: 0.5px; }
    .doc-header-text p { font-size: 0.7rem; margin: 0.25rem 0 0 0; color: #475569; letter-spacing: 0.5px; }
    
    .doc-watermark { position: absolute; inset: 0; opacity: 0.03; pointer-events: none; background-image: url('/spartan_portal_php/assets/images/Batangas_State_Logo.png'); background-position: center; background-repeat: no-repeat; background-size: 60%; }
    
    .doc-title { text-align: center; font-size: 1.5rem; font-weight: 900; text-transform: uppercase; margin: 2rem 0; letter-spacing: 2px; text-decoration: underline; text-underline-offset: 4px; }
    .doc-student-info { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem 2rem; margin-bottom: 2.5rem; font-size: 0.85rem; background: #f8fafc; padding: 1.5rem; border: 1px solid #e2e8f0; border-radius: 0.5rem; }
    .doc-student-info div { display: flex; gap: 0.5rem; border-bottom: 1px solid #cbd5e1; padding-bottom: 0.25rem; }
    .doc-info-label { font-weight: 700; color: #475569; min-width: 100px; text-transform: uppercase; font-size: 0.7rem; }
    .doc-info-val { font-weight: 900; text-transform: uppercase; }
    
    .doc-table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; font-size: 0.8rem; }
    .doc-table th, .doc-table td { border: 1px solid #cbd5e1; padding: 0.75rem; text-align: left; }
    .doc-table th { background: #f1f5f9; font-weight: 900; text-transform: uppercase; font-size: 0.7rem; text-align: center; color: #0f172a; border-bottom: 2px solid #94a3b8; }
    .doc-table td { font-weight: 600; color: #334155; }
    .doc-table tr:nth-child(even) { background-color: #f8fafc; }
    
    .doc-footer { margin-top: 5rem; display: flex; justify-content: space-between; align-items: flex-end; }
    .doc-sig-block { width: 250px; text-align: center; }
    .doc-sig-line { border-top: 1px solid #000; margin-bottom: 0.5rem; padding-top: 0.5rem; font-weight: 900; font-size: 0.85rem; text-transform: uppercase; }
    .doc-sig-title { font-size: 0.7rem; color: #475569; font-style: italic; }
    
    .modal-actions { position: fixed; top: 1.5rem; right: 2rem; display: flex; gap: 1rem; z-index: 10000; }
    .btn-print { background: var(--maroon); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 100px; font-weight: 900; font-size: 0.85rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 6px rgba(227,24,55,0.3); transition: transform 0.2s; text-transform: uppercase; letter-spacing: 1px; }
    .btn-print:hover { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(227,24,55,0.4); }
    .btn-close-modal { background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 50%; cursor: pointer; transition: background 0.2s, transform 0.2s; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
    .btn-close-modal:hover { background: rgba(255,255,255,0.2); transform: rotate(90deg); }

    /* Core Print Override Engine */
    @media print {
        body { background: #fff; }
        body * { visibility: hidden; }
        .doc-paper, .doc-paper * { visibility: visible; }
        .doc-paper { position: absolute; left: 0; top: 0; width: 100%; max-width: none; box-shadow: none; padding: 0; margin: 0; animation: none; }
        .modal-actions { display: none !important; }
        .doc-watermark { display: none !important; } /* Hardcode hide for print cleanliness */
        @page { margin: 0.5in; }
    }
</style>

<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s forwards; padding-top: 1.5rem;">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">University Services</h1>
            <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Access official administration documents and records</p>
        </div>
        <button class="form-submit" style="margin: 0;" onclick="window.print()">
            Print Page
        </button>
    </div>

        <!-- Advanced Filter HUD -->
        <form method="GET" class="filter-bar" id="filter-form">
            <div class="filter-label">
                <div style="background: var(--maroon); width: 8px; height: 8px; border-radius: 50%;"></div>
                Term Document Query:
            </div>
            
            <div style="display: flex; gap: 1rem; align-items: center;">
                <div class="custom-select-wrapper">
                    <select name="ay" class="filter-select" onchange="document.getElementById('filter-form').submit();">
                        <?php
                        if (count($terms) === 0) {
                            echo "<option value='2024-2025' selected>A.Y. 2024-2025</option>";
                        } else {
                            $unique_ays = array_unique(array_column($terms, 'academic_year'));
                            foreach($unique_ays as $ay) {
                                $sel = ($ay == $active_ay) ? 'selected' : '';
                                echo "<option value=\"$ay\" $sel>A.Y. " . htmlspecialchars($ay) . "</option>";
                            }
                        }
                        ?>
                    </select>
                    <svg class="select-chevron" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="custom-select-wrapper">
                    <select name="sem" class="filter-select" onchange="document.getElementById('filter-form').submit();">
                        <?php
                        if (count($terms) === 0) {
                            echo "<option value='First Semester' selected>First Semester</option>";
                        } else {
                            $unique_sems = array_unique(array_column($terms, 'semester'));
                            foreach($unique_sems as $sem) {
                                $sel = ($sem == $active_sem) ? 'selected' : '';
                                echo "<option value=\"$sem\" $sel>" . htmlspecialchars($sem) . "</option>";
                            }
                        }
                        ?>
                    </select>
                    <svg class="select-chevron" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>
            
            <div style="flex: 1; text-align: right;">
                <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); display: inline-flex; align-items: center; gap: 0.5rem; background: var(--bg-slate); padding: 0.4rem 0.8rem; border-radius: 50px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="color: var(--gold);"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Data Validated: <?= date('M d, Y') ?>
                </div>
            </div>
        </form>

        <!-- Premium Interactive Grid -->
        <div class="doc-grid">
            
            <!-- Dynamic Certificate of Registration Card -->
            <div class="premium-doc-card cor-card" onclick="openDocumentPreview('cor')">
                <div>
                    <div class="card-icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg>
                    </div>
                    <h3 class="card-title">Certificate of<br>Registration</h3>
                    <p class="card-desc">Your official assessment blueprint featuring enrolled subjects, specific locations, and schedules for the active term.</p>
                </div>
                
                <div class="card-footer">
                    <div class="card-pill">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--gold);"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span><?= count($active_schedules) ?> Assessed Subjects</span>
                    </div>
                    <div class="card-action">
                        Generate COR <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </div>
                </div>
            </div>

            <!-- Dynamic Report of Grades Card -->
            <div class="premium-doc-card rog-card" onclick="openDocumentPreview('rog')">
                <div>
                    <div class="card-icon-wrapper accent">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/></svg>
                    </div>
                    <h3 class="card-title">Report of<br>Grades</h3>
                    <p class="card-desc">The conclusive academic ledger tracking your performance ratings explicitly mapped to the generated term logic.</p>
                </div>
                
                <div class="card-footer">
                    <div class="card-pill">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="accent"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span><?= count($active_grades) ?> Logged Entries</span>
                    </div>
                    <div class="card-action accent">
                        Generate ROG <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </div>
                </div>
            </div>

            <!-- Expandable Hub: Scholarship Module -->
            <a href="scholarships.php" style="text-decoration: none; display: block;">
                <div class="premium-doc-card" style="background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%); border: 1px solid rgba(255,255,255,0.1);">
                    <div>
                        <div class="card-icon-wrapper" style="color: #60a5fa;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                        </div>
                        <h3 class="card-title">Scholarships &<br>Grants</h3>
                        <p class="card-desc">Track active financial assistance programs, validate grant statuses, and manage scholarship renewals.</p>
                    </div>
                    <div class="card-footer">
                        <div class="card-pill">
                            <span style="color:#60a5fa;">●</span> <span>Active Status</span>
                        </div>
                        <div class="card-action" style="color:#60a5fa;">
                            View Details <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Expandable Hub: Curriculum Checklist -->
            <a href="curriculum.php" style="text-decoration: none; display: block;">
                <div class="premium-doc-card" style="background: linear-gradient(135deg, #059669 0%, #064e3b 100%); border: 1px solid rgba(255,255,255,0.1);">
                    <div>
                        <div class="card-icon-wrapper" style="color: #34d399;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                        </div>
                        <h3 class="card-title">Program<br>Curriculum</h3>
                        <p class="card-desc">Visualize your academic roadmap. Track credited courses, prerequisites, and graduation requirements.</p>
                    </div>
                    <div class="card-footer">
                        <div class="card-pill">
                            <span style="color:#34d399;">✓</span> <span>Program of Study</span>
                        </div>
                        <div class="card-action" style="color:#34d399;">
                            Check Status <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Expandable Hub: Liabilities -->
            <a href="liabilities.php" style="text-decoration: none; display: block;">
                <div class="premium-doc-card" style="background: linear-gradient(135deg, #db2777 0%, #831843 100%); border: 1px solid rgba(255,255,255,0.1);">
                    <div>
                        <div class="card-icon-wrapper" style="color: #f472b6;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        </div>
                        <h3 class="card-title">Clearance &<br>Liabilities</h3>
                        <p class="card-desc">Check your accountability status for laboratory equipment, financial dues, or administrative blockers.</p>
                    </div>
                    <div class="card-footer">
                        <div class="card-pill">
                            <span style="color:#f472b6;">!</span> <span>Accountability Check</span>
                        </div>
                        <div class="card-action" style="color:#f472b6;">
                            View Clearance <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Expandable Hub: Student Handbook -->
            <a href="handbook.php" style="text-decoration: none; display: block;">
                <div class="premium-doc-card" style="background: linear-gradient(135deg, #ca8a04 0%, #713f12 100%); border: 1px solid rgba(255,255,255,0.1);">
                    <div>
                        <div class="card-icon-wrapper" style="color: #fde047;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <h3 class="card-title">Student<br>Handbook</h3>
                        <p class="card-desc">Access the official university charter, code of conduct, and administrative policies in digital format.</p>
                    </div>
                    <div class="card-footer">
                        <div class="card-pill">
                            <span style="color:#fde047;">★</span> <span>Official Document</span>
                        </div>
                        <div class="card-action" style="color:#fde047;">
                            Open Reader <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </div>
                    </div>
                </div>
            </a>
            
        </div>
    </main>
</div>

<!-- ========================================== -->
<!-- MASTER DOCUMENT RENDERING MODAL (OVERLAY)  -->
<!-- ========================================== -->
<div id="doc-preview-modal">
    <div style="width: 100%; max-width: 850px; margin: 0 auto; position: relative;">
        <!-- Action Overlays -->
        <div class="modal-actions">
            <button class="btn-print" onclick="window.print()">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                Print Document
            </button>
            <button class="btn-close-modal" onclick="document.getElementById('doc-preview-modal').style.display='none'">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <!-- The Validated Paper Component -->
        <div class="doc-paper" id="paper-content">
            <div class="doc-watermark"></div> <!-- Central Ghost Watermark -->
            
            <!-- Official Header -->
            <div class="doc-header-official">
                <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="BatStateU" style="width: 80px; height: 80px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));">
                <div class="doc-header-text">
                    <h1>Batangas State University</h1>
                    <h2>The National Engineering University</h2>
                    <p>Alangilan Campus, Golden Country Homes, Alangilan, Batangas City</p>
                </div>
                <!-- Box Placeholder explicitly scaled for ISO documents -->
                <div style="width: 70px; height: 75px; border: 2px dashed #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 0.55rem; font-weight: 700; color: #94a3b8; text-align: center; border-radius: 4px; background: rgba(0,0,0,0.02);">
                    2x2<br>Picture
                </div>
            </div>

            <div class="doc-title" id="paper-title">Document Title</div>

            <!-- Formalized Student Context Sheet -->
            <div class="doc-student-info">
                <div><span class="doc-info-label">Student Name:</span> <span class="doc-info-val"><?= htmlspecialchars($user['last_name'] . ', ' . $user['first_name'] . ' ' . $user['middle_name']) ?></span></div>
                <div><span class="doc-info-label">Student No:</span> <span class="doc-info-val" style="color: var(--maroon); letter-spacing: 1px;"><?= htmlspecialchars($user['sr_code']) ?></span></div>
                <div><span class="doc-info-label">Campus Area:</span> <span class="doc-info-val"><?= htmlspecialchars($user['campus']) ?></span></div>
                <div><span class="doc-info-label">Active Term:</span> <span class="doc-info-val"><?= htmlspecialchars($active_sem . ', ' . $active_ay) ?></span></div>
            </div>

            <!-- Dynamic Table Replaced By JS Engine -->
            <div id="paper-matrix"></div>

            <!-- Official Registrar Stamp simulation -->
            <div class="doc-footer">
                <div>
                    <div style="font-size: 0.65rem; color: #64748b; font-weight: 700; margin-bottom: 0.25rem; text-transform: uppercase;">Doc Authentication</div>
                    <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" style="width:30px; height: 30px; opacity: 0.3; filter: grayscale(100%);">
                </div>
                <div class="doc-sig-block">
                    <div class="doc-sig-line">SYSTEM PORTAL GENERATED</div>
                    <div class="doc-sig-title">Automated Student Ledger System</div>
                    <div style="font-size: 0.6rem; color: #94a3b8; margin-top: 0.5rem; font-family: monospace;">Time Log: <?= date("Y-m-d H:i:s") ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// JSON payload injections explicitly localized for this active query mapping
const dataCOR = <?php echo json_encode($active_schedules); ?>;
const dataROG = <?php echo json_encode($active_grades); ?>;

function openDocumentPreview(type) {
    const modal = document.getElementById('doc-preview-modal');
    const title = document.getElementById('paper-title');
    const matrix = document.getElementById('paper-matrix');
    
    // Clear Matrix
    matrix.innerHTML = '';
    
    let htmlStr = '';

    if (type === 'cor') {
        title.innerText = 'Certificate of Registration';
        htmlStr += '<table class="doc-table">';
        htmlStr += '<tr><th>Subject Code</th><th>Description</th><th>Schedule</th><th>Room</th></tr>';
        
        if (dataCOR.length === 0) {
            htmlStr += '<tr><td colspan="4" style="text-align:center; padding: 2rem;">No schedules mapped for this explicit term.</td></tr>';
        } else {
            dataCOR.forEach(s => {
                const dayShort = s.day_of_week.substring(0, 3);
                const tStart = s.start_time.substring(0,5);
                const tEnd = s.end_time.substring(0,5);
                
                htmlStr += `<tr>
                    <td style="text-align:center;">${s.subject_code}</td>
                    <td>${s.description}</td>
                    <td style="text-align:center;">${dayShort} ${tStart} - ${tEnd}</td>
                    <td style="text-align:center;">${s.room}</td>
                </tr>`;
            });
        }
        htmlStr += '</table>';

    } else if (type === 'rog') {
        title.innerText = 'Report of Grades';
        htmlStr += '<table class="doc-table">';
        htmlStr += '<tr><th>Subject Code</th><th>Description</th><th>Units</th><th>Final Grade</th><th>Remarks</th></tr>';
        
        if (dataROG.length === 0) {
            htmlStr += '<tr><td colspan="5" style="text-align:center; padding: 2rem;">No grades submitted for this explicit term.</td></tr>';
        } else {
            dataROG.forEach(g => {
                htmlStr += `<tr>
                    <td style="text-align:center;">${g.subject_code}</td>
                    <td>${g.description}</td>
                    <td style="text-align:center;">${g.units}</td>
                    <td style="text-align:center; font-weight: 900; color: ${g.final_grade <= 3.0 ? '#166534' : '#991b1b'};">${g.final_grade || 'TBA'}</td>
                    <td style="text-align:center;">${g.remarks}</td>
                </tr>`;
            });
        }
        htmlStr += '</table>';
    }

    matrix.innerHTML = htmlStr;
    modal.style.display = 'block';
}
</script>

</main>
</div>
</body>
</html>
