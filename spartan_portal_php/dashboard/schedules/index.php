<?php 
require_once '../../includes/db.php';

$user_id = $_SESSION['user_id'];

// If user hasn't explicitly set buildings (i.e. old format data or empty schedule), flush and inject precise BatStateU datasets
$stmt = $pdo->prepare("SELECT COUNT(*) FROM schedules WHERE user_id = ? AND building != 'Main Building'");
$stmt->execute([$user_id]);
if ($stmt->fetchColumn() == 0) {
    // Flush old un-migrated records to guarantee clean UI experience
    $pdo->prepare("DELETE FROM schedules WHERE user_id = ?")->execute([$user_id]);

    // Inject highly localized realistic BatStateU Freshman CS Schedule
    $dummy_query = "INSERT INTO schedules (user_id, subject_code, description, day_of_week, start_time, end_time, building, room) VALUES
    (?, 'CS 111', 'Computer Programming 1', 'Monday', '07:30:00', '10:30:00', 'CICS Building', 'Lab 1'),
    (?, 'GE 1', 'Understanding the Self', 'Tuesday', '09:00:00', '10:30:00', 'CICS Building', 'Rm 402'),
    (?, 'PE 1', 'Physical Fitness', 'Tuesday', '15:00:00', '17:00:00', 'Athletics Div', 'Gymnasium'),
    (?, 'CS 111', 'Computer Programming 1', 'Wednesday', '07:30:00', '09:30:00', 'CICS Building', 'Rm 305'),
    (?, 'IT 111', 'Introduction to Computing', 'Thursday', '10:00:00', '13:00:00', 'CICS Building', 'Lab 3'),
    (?, 'GE 1', 'Understanding the Self', 'Friday', '09:00:00', '10:30:00', 'CICS Building', 'Rm 402'),
    (?, 'MATH 111', 'College Algebra', 'Friday', '13:00:00', '16:00:00', 'CEA Building', 'Rm 201')";
    
    $inject = $pdo->prepare($dummy_query);
    $inject->execute([$user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id]);
}

// Fetch user schedule
$fetch = $pdo->prepare("SELECT * FROM schedules WHERE user_id = ? ORDER BY start_time ASC");
$fetch->execute([$user_id]);
$schedules_raw = $fetch->fetchAll();

// Group by day for the Grid
$days_of_week = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$schedule_map = [];
foreach($days_of_week as $day) { $schedule_map[$day] = []; }

foreach($schedules_raw as $s) {
    if(isset($schedule_map[$s['day_of_week']])) {
        $schedule_map[$s['day_of_week']][] = $s;
    }
}

// Determine unique subjects explicitly, mapping descriptions and accumulating distinct schedules (Day, Time, Room layout)
$unique_subjects = [];
foreach($schedules_raw as $s) {
    if(!isset($unique_subjects[$s['subject_code']])) {
        $unique_subjects[$s['subject_code']] = [
            'description' => $s['description'],
            'scheds' => []
        ];
    }
    
    $start_fmt = date("g:i A", strtotime($s['start_time']));
    $end_fmt = date("g:i A", strtotime($s['end_time']));
    $day_short = substr($s['day_of_week'], 0, 3);
    
    // Push distinct time and room mapping explicitly separated
    $sched_entry = [
        'time' => "{$day_short} {$start_fmt} - {$end_fmt}",
        'building' => $s['building'],
        'room' => $s['room']
    ];
    if (!in_array($sched_entry, $unique_subjects[$s['subject_code']]['scheds'])) {
        $unique_subjects[$s['subject_code']]['scheds'][] = $sched_entry;
    }
}

// Expansive visual palette for stylish rendering
$palettes = [
    ['bg' => '#dbeafe', 'border' => '#3b82f6', 'text' => '#1e40af'], /* Blue */
    ['bg' => '#fef08a', 'border' => '#eab308', 'text' => '#a16207'], /* Gold */
    ['bg' => '#dcfce7', 'border' => '#22c55e', 'text' => '#166534'], /* Emerald */
    ['bg' => '#fee2e2', 'border' => '#ef4444', 'text' => '#991b1b'], /* Red */
    ['bg' => '#f3e8ff', 'border' => '#a855f7', 'text' => '#6b21a8'], /* Purple */
    ['bg' => '#ffedd5', 'border' => '#f97316', 'text' => '#9a3412'], /* Orange */
    ['bg' => '#ccfbf1', 'border' => '#14b8a6', 'text' => '#115e59'], /* Teal */
    ['bg' => '#e2e8f0', 'border' => '#64748b', 'text' => '#334155']  /* Slate */
];

$color_map = [];
$c_idx = 0;
foreach(array_keys($unique_subjects) as $code) {
    $color_map[$code] = $palettes[$c_idx % count($palettes)];
    $c_idx++;
}


?>

<?php include '../../includes/sidebar.php'; ?>

<style>
    .schedule-wrapper {
        background: var(--white);
        border: 1px solid var(--border-slate);
        border-radius: 1rem;
        padding: 0.5rem 1rem;
        overflow-x: auto;
    }
    .schedule-grid {
        display: flex;
        min-width: 900px;
        position: relative;
    }
    .time-axis {
        width: 50px;
        flex-shrink: 0;
        position: relative;
        height: 540px; /* 12 hours from 7AM to 7PM * 45px */
    }
    .time-slot {
        height: 45px;
        position: relative;
    }
    .time-slot span {
        position: absolute;
        top: -10px;
        right: 15px;
        font-size: 0.75rem;
        color: var(--text-slate-500);
        font-weight: 700;
        background: var(--white);
        padding: 0 4px;
    }
    .time-line {
        position: absolute;
        top: 0; left: 60px; right: 0;
        height: 1px;
        background: var(--border-slate);
        opacity: 0.5;
        z-index: 1;
    }

    .day-column {
        flex: 1;
        border-left: 1px solid var(--border-slate);
        position: relative;
        height: 540px;
    }
    .day-header {
        text-align: center;
        font-weight: 900;
        font-size: 0.85rem;
        padding-bottom: 1rem;
        color: var(--text-slate-900);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .class-block {
        position: absolute;
        width: calc(100% - 10px);
        left: 5px;
        border-left: 4px solid;
        border-radius: 0.35rem;
        padding: 0.25rem 0.5rem;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        z-index: 10;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }
    .class-block:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        z-index: 20;
    }
    /* Dark mode overrides */
    .dark-theme .time-slot span { background: var(--bg-slate); }
    .dark-theme .class-block { opacity: 0.85; }

    /* ---- PROFESSIONAL PRINT LAYOUT ---- */
    .print-only-header { display: none; }
    @media print {
        @page { size: landscape; margin: 10mm; }
        body * { visibility: hidden; }
        body { background: white !important; margin: 0; padding: 0; width: 100%; }
        
        /* Force color backgrounds to render to retain subject color-coding */
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        
        /* Show only the schedule block and custom header */
        .dashboard-container, .dashboard-container * { visibility: visible; }
        .dashboard-layout { display: block !important; margin: 0 !important; padding: 0 !important; }
        .sidebar, .topbar, button, a { display: none !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; }
        
        /* Allow browser print-engine to auto-fit naturally without scaling overlaps */
        .dashboard-container { 
            position: absolute; left: 0; top: 0; 
            padding: 0 !important; margin: 0 !important; 
            animation: none !important; 
            width: 100% !important;
            height: 100% !important;
            page-break-inside: avoid !important;
        }
        
        /* Clean up borders for print */
        .schedule-wrapper { border: 2px solid #000 !important; border-radius: 0 !important; box-shadow: none !important; margin: 0 !important; padding: 0 !important; overflow: visible !important; }
        .schedule-grid { min-width: 100% !important; }
        .day-column { border-left: 1px solid #000 !important; }
        .time-line { background: #000 !important; opacity: 0.2 !important; }
        .class-block { box-shadow: inset 0 0 0 1px rgba(0,0,0,0.2) !important; border-left: 4px solid !important; }
        
        /* Inject the official print header */
        .print-only-header { visibility: visible; display: flex !important; flex-direction: column; align-items: center; justify-content: center; text-align: center; border-bottom: 2px solid #000; padding-bottom: 1rem; margin-bottom: 1rem; width: 100%; }
        .print-only-header img { width: 60px; height: 60px; margin-bottom: 0.5rem; filter: grayscale(100%); }
        .print-only-header h2 { margin: 0; font-size: 1.25rem; font-weight: 900; text-transform: uppercase; color: #000; }
        .print-only-header p { margin: 0; font-size: 0.85rem; color: #333; font-weight: 700; }

        /* Hide the default screen headers and buttons */
        .no-print { display: none !important; }
    }
</style>

<main class="dashboard-container" style="animation: scale-in 0.4s forwards;">
    
    <!-- Print Only Official Header -->
    <div class="print-only-header">
        <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="BSU Logo">
        <h2>Batangas State University - The National Engineering University</h2>
        <p>OFFICIAL ACADEMIC SCHEDULE: <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . ($_SESSION['last_name'] ?? '')); ?></p>
        <p style="font-size: 0.75rem; font-weight: 500;">Academic Year 2024-2025 | First Semester | Generated: <?php echo date('Y-m-d H:i'); ?></p>
    </div>

    <div class="no-print" style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Class Schedule</h1>
            <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Academic Year 2024-2025, First Semester</p>
        </div>
        <button onclick="window.print()" class="form-submit" style="margin:0; display:flex; align-items:center; gap:0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
            Print Schedule
        </button>
    </div>

    <!-- The Ledger System -->
    <?php if(count($unique_subjects) > 0): ?>
    <div class="no-print" style="background: var(--white); border: 1px solid var(--border-slate); border-radius: 0.75rem; padding: 1rem 1.5rem; margin-bottom: 2rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <h3 style="font-size: 0.75rem; font-weight: 900; text-transform: uppercase; color: var(--text-slate-500); margin: 0 0 1rem 0; letter-spacing: 1px;">Enrolled Subjects Ledger</h3>
        
        <!-- Pseudo-Table Header -->
        <div style="display: grid; grid-template-columns: 30px 100px 2fr 2fr 1.5fr; padding: 0.5rem 1rem 0.5rem 0.5rem; font-size: 0.7rem; font-weight: 900; color: var(--text-slate-500); border-bottom: 2px solid var(--border-slate); text-transform: uppercase;">
            <div></div> <!-- Color -->
            <div>Course Code</div>
            <div>Description</div>
            <div>Schedule</div>
            <div>Room</div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.35rem; margin-top: 0.5rem;">
            <?php foreach($unique_subjects as $code => $data): 
                $c = $color_map[$code]; 
            ?>
                <!-- Pseudo-Table Row -->
                <div style="display: grid; grid-template-columns: 30px 100px 2fr 2fr 1.5fr; align-items: start; padding: 0.75rem 1rem 0.75rem 0.5rem; background-color: <?= $c['bg'] ?>; border-radius: 0.5rem; transition: transform 0.2s, box-shadow 0.2s; cursor: pointer; border-left: 4px solid <?= $c['border'] ?>;" onmouseover="this.style.transform='translateX(4px)'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='none';">
                    
                    <!-- Color Swatch Indicator (Optional fallback) -->
                    <div style="margin-top: 2px; padding-left: 0.25rem;">
                        <div style="width: 12px; height: 12px; border-radius: 50%; background: <?= $c['border'] ?>;"></div>
                    </div>
                    
                    <!-- Course Code -->
                    <div style="font-weight: 900; font-size: 0.85rem; color: <?= $c['text'] ?>;">
                        <?= htmlspecialchars($code) ?>
                    </div>
                    
                    <!-- Description -->
                    <div style="font-size: 0.75rem; color: var(--text-slate-600); font-weight: 700; padding-right: 1rem; line-height: 1.3;">
                        <?= htmlspecialchars($data['description']) ?>
                    </div>
                    
                    <!-- Schedule List -->
                    <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                        <?php foreach($data['scheds'] as $sched_entry): ?>
                            <div style="font-size: 0.7rem; color: var(--text-slate-600); font-weight: 700;">
                                ⏱️ <?= htmlspecialchars($sched_entry['time']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Room List & Building -->
                    <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                        <?php foreach($data['scheds'] as $sched_entry): ?>
                            <div style="font-size: 0.7rem; color: var(--text-slate-600); font-weight: 700; display: flex; flex-direction: column;">
                                <span>📍 <?= htmlspecialchars($sched_entry['room']) ?></span>
                                <span style="font-size: 0.6rem; opacity: 0.7; padding-left: 1.15rem;"><?= htmlspecialchars($sched_entry['building']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="schedule-wrapper">
        <!-- Render grid calendar -->
        <div class="schedule-grid">
            
            <!-- Time Axis (7:00 AM to 7:00 PM) -->
            <div class="time-axis" style="margin-top: 35px;">
                <?php for($i = 7; $i <= 19; $i++): 
                    $label = $i > 12 ? ($i-12).':00 PM' : ($i==12 ? '12:00 PM' : $i.':00 AM');
                ?>
                    <div class="time-slot" style="height: 45px;"><span><?= $label ?></span></div>
                <?php endfor; ?>
            </div>

            <!-- Background Grid Lines -->
            <div style="position: absolute; top: 35px; bottom: 0; left: 0; right: 0; z-index: 1;">
                <?php for($i = 7; $i <= 19; $i++): ?>
                    <div class="time-line" style="top: <?= ($i-7)*45 ?>px;"></div>
                <?php endfor; ?>
            </div>

            <!-- Day Columns -->
            <?php foreach($days_of_week as $day): ?>
                <div style="flex: 1; z-index: 5;">
                    <div class="day-header"><?= $day ?></div>
                    <div class="day-column">
                        <?php 
                        foreach($schedule_map[$day] as $cls): 
                            // Calculate positioning
                            $st = explode(':', $cls['start_time']);
                            $et = explode(':', $cls['end_time']);
                            $start_float = (float)$st[0] + ((float)$st[1] / 60);
                            $end_float = (float)$et[0] + ((float)$et[1] / 60);
                            
                            $top = ($start_float - 7) * 45; // 7 AM is offset 0
                            $height = ($end_float - $start_float) * 45;
                            
                            // Style via deterministic mapped index
                            $c = $color_map[$cls['subject_code']];
                            $start_fmt = date("g:i A", strtotime($cls['start_time']));
                            $end_fmt = date("g:i A", strtotime($cls['end_time']));
                        ?>
                            <div class="class-block" style="top: <?= $top ?>px; height: <?= $height ?>px; background-color: <?= $c['bg'] ?>; border-left-color: <?= $c['border'] ?>; color: <?= $c['text'] ?>; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
                                <div style="font-weight: 900; font-size: 0.95rem; letter-spacing: 0.5px;"><?= htmlspecialchars($cls['subject_code']) ?></div>
                                <div style="font-size: 0.7rem; font-weight: 900; opacity: 0.8; margin-top: 2px;"><?= htmlspecialchars($cls['room']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</main>
</div>
</body>
</html>
