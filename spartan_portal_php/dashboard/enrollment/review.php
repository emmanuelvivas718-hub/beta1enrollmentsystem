<?php
require_once '../../includes/db.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../../auth/login.php"); exit; }
$current_page = 'enrollment';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['subjects'])) {
    header("Location: index.php");
    exit;
}

$selected_subjects = [];
$total_units = 0;
foreach ($_POST['subjects'] as $json_subject) {
    if (get_magic_quotes_gpc()) {
        $json_subject = stripslashes($json_subject);
    }
    $sub = json_decode($json_subject, true);
    if ($sub) {
        $selected_subjects[] = $sub;
        $total_units += (int)$sub['units'];
    }
}
$assessment_total = $total_units * 2500;

// The prompt stated: "if the student is 100 percent scholar it will go on the confirmation page"
$is_full_scholar = true; // Simulating 100% Free Higher Education Grant 
$target_action = $is_full_scholar ? 'confirmation.php' : 'payment.php';
?>

<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s forwards; padding-top: 2rem;">
    <!-- Back Navigation -->
    <a href="/spartan_portal_php/dashboard/enrollment/" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--text-slate-500); text-decoration: none; font-weight: 700; font-size: 0.85rem; margin-bottom: 1.5rem; transition: color 0.2s;" onmouseover="this.style.color='var(--maroon)';" onmouseout="this.style.color='var(--text-slate-500)';">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Back to Subject Selection
    </a>

    <div style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Review Pre-Enrolled Subjects</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Please meticulously confirm your selected courses before proceeding to assessment and payment.</p>
    </div>

    <!-- Steps Indicator -->
    <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 3rem; overflow-x: auto;">
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--maroon); color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 900;">✓</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--maroon);"></div>
            <span style="font-weight: 700; color: var(--text-slate-900);">Select Subjects</span>
            <div style="width: 2rem; height: 0.25rem; background: var(--maroon);"></div>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--maroon); color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 900;">2</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--border-slate);"></div>
            <span style="font-weight: 700; color: var(--maroon);">Review</span>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--bg-slate); border: 2px solid var(--border-slate); color: var(--text-slate-400); display: flex; justify-content: center; align-items: center; font-weight: 900;">3</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--border-slate);"></div>
            <span style="font-weight: 700; color: var(--text-slate-400);">Payment</span>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--bg-slate); border: 2px solid var(--border-slate); color: var(--text-slate-400); display: flex; justify-content: center; align-items: center; font-weight: 900;">4</div>
            <span style="font-weight: 700; color: var(--text-slate-400);">Confirmation</span>
        </div>
    </div>


    <div style="max-width: 800px; margin: 0 auto; background: var(--white); border-radius: 1rem; border: 1px solid var(--border-slate); padding: 2rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <h2 style="font-size: 1.25rem; font-weight: 900; margin: 0 0 1.5rem 0; color: var(--text-slate-900);">Selected Curriculum Courses</h2>
        
        <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
            <?php foreach($selected_subjects as $sub): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #f8fafc; border-radius: 0.75rem; border: 1px solid #e2e8f0;">
                <div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.25rem;">
                        <span style="font-size: 0.95rem; font-weight: 900; color: var(--maroon);"><?php echo htmlspecialchars($sub['code']); ?></span>
                        <?php if($sub['type'] == 'MAJOR'): ?>
                            <span style="font-size: 0.55rem; background: #fee2e2; color: #b91c1c; padding: 0.15rem 0.4rem; border-radius: 4px; font-weight: 900; letter-spacing: 0.5px;">MAJOR</span>
                        <?php else: ?>
                            <span style="font-size: 0.55rem; background: #e0e7ff; color: #4338ca; padding: 0.15rem 0.4rem; border-radius: 4px; font-weight: 900; letter-spacing: 0.5px;">REQUIRED</span>
                        <?php endif; ?>
                    </div>
                    <p style="font-size: 0.85rem; font-weight: 700; color: var(--text-slate-700); margin: 0;"><?php echo htmlspecialchars($sub['name']); ?></p>
                </div>
                <span class="badge-outline bg-white" style="font-size: 0.85rem; padding: 0.5rem 1rem;"><?php echo $sub['units']; ?> units</span>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="background: var(--bg-slate); border-radius: 1rem; padding: 2rem; margin-bottom: 2.5rem; border: 2px solid var(--border-slate);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <span style="font-size: 0.95rem; font-weight: 700; color: var(--text-slate-600); text-transform: uppercase;">Total Units</span>
                <span style="font-size: 1.25rem; font-weight: 900; color: var(--text-slate-900);"><?php echo $total_units; ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 2px dashed #cbd5e1;">
                <span style="font-size: 0.95rem; font-weight: 900; color: var(--maroon); text-transform: uppercase;">Assessment Total</span>
                <span style="font-size: 2.5rem; font-weight: 900; color: var(--maroon);">₱<?php echo number_format($assessment_total); ?></span>
            </div>
        </div>

        <form method="POST" action="<?php echo $target_action; ?>" style="display: flex; gap: 1rem;">
            <a href="index.php" class="form-submit" style="display: flex; justify-content: center; align-items: center; background: var(--bg-slate); color: var(--text-slate-900); border: 1px solid var(--border-slate); flex: 1; text-decoration: none;">CANCEL & EDIT</a>
            <button type="submit" class="form-submit" style="margin: 0; flex: 2; font-size: 1.1rem;">PROCEED TO PAYMENT LOG</button>
        </form>

    </div>

</main>
</div>
</body>
</html>
