<?php
require_once '../../includes/db.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../../auth/login.php"); exit; }
$current_page = 'enrollment';
?>

<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s forwards; padding-top: 2rem;">
    <!-- Steps Indicator -->
    <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 3rem; overflow-x: auto;">
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--maroon); color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 900;">✓</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--maroon);"></div>
            <span style="font-weight: 700; color: var(--text-slate-900);">Select Subjects</span>
            <div style="width: 2rem; height: 0.25rem; background: var(--maroon);"></div>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--maroon); color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 900;">✓</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--maroon);"></div>
            <span style="font-weight: 700; color: var(--text-slate-900);">Review</span>
            <div style="width: 2rem; height: 0.25rem; background: var(--maroon);"></div>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--maroon); color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 900;">✓</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--maroon);"></div>
            <span style="font-weight: 700; color: var(--maroon);">Payment</span>
            <div style="width: 2rem; height: 0.25rem; background: var(--maroon);"></div>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--maroon); color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 900;">4</div>
            <span style="font-weight: 700; color: var(--maroon);">Confirmation</span>
        </div>
    </div>

    <div style="max-width: 600px; margin: 0 auto; text-align: center; background: var(--white); border-radius: 1rem; border: 1px solid var(--border-slate); padding: 4rem 3rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
        
        <!-- Confetti-style background element -->
        <div style="width: 80px; height: 80px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem auto; color: #166534;">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        
        <h1 style="font-size: 2rem; font-weight: 900; margin: 0 0 1rem 0; color: #16a34a;">Enrollment Successful!</h1>
        <div style="margin-bottom: 2.5rem;">
            <p style="font-size: 1rem; color: var(--text-slate-600); line-height: 1.6; margin-bottom: 1rem;">
                Your enrollment assessment has been fully processed and covered by the <strong>100% Free Higher Education (FHE) Tuition Subsidy</strong>.
            </p>
            <p style="font-size: 0.875rem; color: var(--text-slate-500); font-weight: 500;">
                Your class schedules are now securely finalized. Welcome to the new semester!
            </p>
        </div>
        
        <a href="/spartan_portal_php/dashboard/academics/" class="form-submit" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; max-width: 300px; text-decoration: none; background: #16a34a;">
            RETURN TO ACADEMICS
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>

</main>
</div>
</body>
</html>
