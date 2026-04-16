<?php 
require_once '../../includes/db.php';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM schedules WHERE user_id = ? ORDER BY day_of_week ASC, start_time ASC");
$stmt->execute([$user_id]);
$schedules_raw = $stmt->fetchAll();

// Group subjects uniquely for Course Cards (LMS style)
$courses = [];
foreach($schedules_raw as $s) {
    if(!isset($courses[$s['subject_code']])) {
        // Generate a deterministic random gradient based on subject code
        $hash = md5($s['subject_code']);
        $hue1 = hexdec(substr($hash, 0, 2)) % 360;
        $hue2 = ($hue1 + 40) % 360;
        
        $courses[$s['subject_code']] = [
            'code' => $s['subject_code'],
            'title' => $s['description'],
            'schedule' => $s['day_of_week'] . ' ' . date('g:i A', strtotime($s['start_time'])) . ' - ' . date('g:i A', strtotime($s['end_time'])),
            'room' => $s['building'] . ' ' . $s['room'],
            'instructor' => 'Assigned Faculty',
            'gradient' => "linear-gradient(135deg, hsl({$hue1}, 70%, 40%) 0%, hsl({$hue2}, 70%, 30%) 100%)"
        ];
    }
}
?>

<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Subjects</h1>
            <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Your active digital classrooms and coursework</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button class="form-submit" style="background: var(--white); color: var(--text-slate-900); border: 1px solid var(--border-slate); margin: 0; padding: 0.5rem 1rem;">
                <span style="font-size:0.875rem;">To-Do</span>
            </button>
            <button class="form-submit" style="background: var(--white); color: var(--text-slate-900); border: 1px solid var(--border-slate); margin: 0; padding: 0.5rem 1rem;">
                <span style="font-size:0.875rem;">Calendar</span>
            </button>
        </div>
    </div>

    <!-- Classroom Container Layout -->
    <div style="display: grid; grid-template-columns: 1fr 300px; gap: 2rem; align-items: start;">
        
        <!-- Main Grid: Course Cards -->
        <div>
            <?php if (empty($courses)): ?>
                <div style="background: var(--white); border: 2px dashed var(--border-slate); border-radius: 1rem; padding: 4rem 2rem; text-align: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-slate-400); margin-bottom: 1rem;"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
                    <p style="color: var(--text-slate-600); font-weight: 700; margin: 0 0 1.5rem 0;">No active subscriptions for the current term.</p>
                    <a href="/spartan_portal_php/dashboard/enrollment/" class="form-submit" style="display: inline-block; text-decoration: none; width: auto; padding: 0.75rem 2rem;">Assess Enrollment</a>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($courses as $c): ?>
                        <div class="dash-card" style="padding: 0; overflow: hidden; border-radius: 1.25rem; border: 1px solid var(--border-slate); cursor: pointer; display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 20px -5px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                            <div style="height: 120px; background: <?= $c['gradient'] ?>; padding: 1.5rem; position: relative;">
                                <h3 style="color: white; font-size: 1.25rem; font-weight: 900; margin: 0; line-height: 1.2; text-shadow: 0 1px 2px rgba(0,0,0,0.2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($c['title']) ?>"><?= htmlspecialchars($c['title']) ?></h3>
                                <p style="color: rgba(255,255,255,0.9); font-size: 0.875rem; font-weight: 500; margin: 0.25rem 0 0 0;"><?= htmlspecialchars($c['code']) ?></p>
                                
                                <div style="position: absolute; right: 1.5rem; bottom: -24px; width: 64px; height: 64px; border-radius: 50%; background: #e2e8f0; border: 4px solid var(--white); overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($c['instructor']) ?>&background=random" style="width:100%; height:100%; object-fit:cover;">
                                </div>
                            </div>
                            <div style="padding: 2.5rem 1.5rem 1.5rem 1.5rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                <div style="margin-bottom: 0.5rem;">
                                    <p style="font-size: 0.75rem; color: var(--text-slate-600); font-weight: 700; margin: 0;">Due Monday</p>
                                    <p style="font-size: 0.875rem; color: var(--text-slate-900); margin: 0.25rem 0 0 0;">Chapter 1 Quiz</p>
                                </div>
                            </div>
                            <div style="border-top: 1px solid var(--border-slate); padding: 1rem 1.5rem; display: flex; justify-content: flex-end; gap: 1rem; background: var(--bg-slate);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-slate-500); cursor:pointer;"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-slate-500); cursor:pointer;"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Panel: Upcoming & To-Do -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="dash-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h3 style="font-size: 1rem; font-weight: 900; margin: 0;">Upcoming</h3>
                    <a href="#" style="font-size: 0.75rem; color: var(--maroon); font-weight: 700;">View All</a>
                </div>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div>
                        <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); text-transform: uppercase; margin: 0 0 0.25rem 0;">Tomorrow</p>
                        <p style="font-size: 0.875rem; font-weight: 900; margin: 0; color: var(--text-slate-900);">Module 3 Lab Exercise</p>
                        <p style="font-size: 0.75rem; color: var(--text-slate-600); margin: 0.1rem 0 0 0;">Due 11:59 PM</p>
                    </div>
                    <div style="border-top: 1px solid var(--border-slate); padding-top: 1rem;">
                        <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); text-transform: uppercase; margin: 0 0 0.25rem 0;">Friday</p>
                        <p style="font-size: 0.875rem; font-weight: 900; margin: 0; color: var(--text-slate-900);">Midterm Reflection Paper</p>
                        <p style="font-size: 0.75rem; color: var(--text-slate-600); margin: 0.1rem 0 0 0;">Due 5:00 PM</p>
                    </div>
                </div>
            </div>
            
            <div class="dash-card">
                <h3 style="font-size: 1rem; font-weight: 900; margin: 0 0 1rem 0; color: var(--maroon);">Classroom Announcements</h3>
                <p style="font-size: 0.875rem; color: var(--text-slate-600); font-weight: 500; font-style: italic; text-align: center; margin: 0; padding: 2rem 0;">No active posts from instructors.</p>
            </div>
        </div>
    </div>
</main>
</div>
</body>
</html>
