<?php
require_once '../../includes/db.php';

$subject_code = $_GET['code'] ?? '';
if (empty($subject_code)) {
    header('Location: /spartan_portal_php/dashboard/academics/');
    exit;
}

$user_id = $_SESSION['user_id'];

// Verify enrollment and fetch subject details
$stmt = $pdo->prepare("SELECT * FROM schedules WHERE user_id = ? AND subject_code = ?");
$stmt->execute([$user_id, $subject_code]);
$course = $stmt->fetch();

if (!$course) {
    // Security check: User not enrolled or course doesn't exist
    header('Location: /spartan_portal_php/dashboard/academics/');
    exit;
}

?>

<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;">
    
    <!-- Classroom Hero Header -->
    <div style="background: linear-gradient(135deg, var(--maroon) 0%, #4a0000 100%); border-radius: 1rem; padding: 3rem 2rem; margin-bottom: 2rem; position: relative; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(128, 0, 0, 0.4);">
        <!-- Abstract geometric decoration mimicking Google Classroom banner art -->
        <div style="position: absolute; top: -50%; right: -10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(255,215,0,0.1) 0%, rgba(255,255,255,0) 70%); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -20%; right: 20%; width: 300px; height: 300px; background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0) 70%); border-radius: 50%;"></div>
        
        <div style="position: relative; z-index: 10;">
            <p style="color: rgba(255,255,255,0.8); font-size: 1rem; font-weight: 700; margin: 0 0 0.5rem 0; font-family: monospace; letter-spacing: 2px;"><?php echo htmlspecialchars($course['subject_code']); ?></p>
            <h1 style="color: var(--white); font-size: 2.5rem; font-weight: 900; margin: 0 0 0.5rem 0; line-height: 1.1;"><?php echo htmlspecialchars($course['description']); ?></h1>
            <p style="color: rgba(255,255,255,0.9); font-size: 0.9rem; font-weight: 500; margin: 0;">Schedule: <?php echo htmlspecialchars($course['day_of_week']) . ' (' . date('g:i A', strtotime($course['start_time'])) . ' - ' . date('g:i A', strtotime($course['end_time'])) . ')'; ?></p>
        </div>
    </div>

    <!-- Classroom Digital Stream Split Layout -->
    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem;">
        
        <!-- Left Sidebar Radar -->
        <div>
            <!-- Radar Card -->
            <div class="dash-card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                <p style="font-size: 0.875rem; font-weight: 900; margin: 0 0 1rem 0; color: var(--text-slate-900);">Upcoming Tasks</p>
                
                <div style="margin-bottom: 1rem; padding-left: 1rem; border-left: 3px solid var(--maroon);">
                    <p style="font-size: 0.8rem; font-weight: 700; color: var(--maroon); margin: 0;">Tommorow</p>
                    <p style="font-size: 0.85rem; font-weight: 500; color: var(--text-slate-600); margin: 0;">Midterm Concept Map</p>
                </div>
                
                <div style="padding-left: 1rem; border-left: 3px solid #eab308;">
                    <p style="font-size: 0.8rem; font-weight: 700; color: #ca8a04; margin: 0;">Friday</p>
                    <p style="font-size: 0.85rem; font-weight: 500; color: var(--text-slate-600); margin: 0;">Research Paper Draft v1</p>
                </div>

                <a href="#" style="display: block; text-align: center; color: var(--maroon); font-size: 0.8rem; font-weight: 700; text-decoration: none; margin-top: 1.5rem;">View all tasks</a>
            </div>

            <!-- Virtual Link -->
            <div class="dash-card" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
                <p style="font-size: 0.875rem; font-weight: 900; margin: 0; color: var(--text-slate-900);">Digital Meeting Room</p>
                <div style="display: flex; align-items: center; gap: 0.5rem; background: #e0e7ff; color: #4338ca; padding: 0.5rem 0.75rem; border-radius: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15.6 11.6L22 7v10l-6.4-4.5v-1zM4 5h9a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7c0-1.1.9-2 2-2z"/></svg>
                    <span style="font-size: 0.75rem; font-weight: 700;">Join GMeet Chamber</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Material Stream -->
        <div>
            <!-- Faculty Announcement Block -->
            <div class="dash-card" style="margin-bottom: 2rem; display: flex; gap: 1rem; align-items: flex-start;">
                <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="Faculty" style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid var(--border-slate);">
                <div style="flex: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <p style="font-weight: 900; font-size: 1rem; margin: 0;">Prof. Assigned Faculty</p>
                        <p style="font-size: 0.75rem; color: var(--text-slate-500); margin: 0;">Oct 12, 08:30 AM</p>
                    </div>
                    <p style="font-size: 0.9rem; color: var(--text-slate-700); line-height: 1.5; margin: 0 0 1rem 0;">Good morning Red Spartans! Please download the attached syllabus and the chapter 1 presentation slides. We will discuss these parameters extensively during tomorrow's synchronous phase.</p>
                    
                    <!-- Material Attachments Wrapper -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        
                        <!-- File 1: PDF -->
                        <a href="#" onclick="alert('Downloading: Officially Registered Syllabus.pdf\n(This is an interactive simulation link)'); return false;" style="text-decoration: none; color: inherit;">
                            <div style="display: flex; align-items: center; gap: 1rem; border: 1px solid var(--border-slate); padding: 0.75rem; border-radius: 0.75rem; transition: background 0.2s; cursor: pointer;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                                <div style="background: #fee2e2; color: #dc2626; border-radius: 0.5rem; padding: 0.75rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                </div>
                                <div style="flex: 1; overflow: hidden;">
                                    <p style="font-size: 0.875rem; font-weight: 700; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Course_Syllabus_Official.pdf</p>
                                    <p style="font-size: 0.75rem; font-weight: 500; color: var(--text-slate-500); margin: 0;">PDF Document</p>
                                </div>
                            </div>
                        </a>

                        <!-- File 2: PPT -->
                        <a href="#" onclick="alert('Downloading: Chapter 1 Introduction Deck.pptx\n(This is an interactive simulation link)'); return false;" style="text-decoration: none; color: inherit;">
                            <div style="display: flex; align-items: center; gap: 1rem; border: 1px solid var(--border-slate); padding: 0.75rem; border-radius: 0.75rem; transition: background 0.2s; cursor: pointer;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                                <div style="background: #ffedd5; color: #ea580c; border-radius: 0.5rem; padding: 0.75rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                </div>
                                <div style="flex: 1; overflow: hidden;">
                                    <p style="font-size: 0.875rem; font-weight: 700; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Chapter_01_Intro_Deck.pptx</p>
                                    <p style="font-size: 0.75rem; font-weight: 500; color: var(--text-slate-500); margin: 0;">PowerPoint</p>
                                </div>
                            </div>
                        </a>

                    </div>
                </div>
            </div>

            <!-- Standalone Material Post block -->
            <div class="dash-card" style="margin-bottom: 2rem; display: flex; gap: 1rem; align-items: center; border-left: 4px solid var(--maroon);">
                <div style="background: var(--maroon); color: var(--white); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                </div>
                <div>
                    <h3 style="font-size: 1rem; font-weight: 900; margin: 0 0 0.25rem 0;">Prof. Assigned Faculty posted a new material</h3>
                    <p style="font-size: 0.75rem; color: var(--text-slate-500); margin: 0;">Resource: Video Lecture Subnetting</p>
                </div>
            </div>

        </div>
    </div>
</main>
</div> <!-- Close dashboard wrapper from sidebar -->
</body>
</html>
