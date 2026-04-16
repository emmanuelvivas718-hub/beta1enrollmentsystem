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
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--maroon); color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 900;">3</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--border-slate);"></div>
            <span style="font-weight: 700; color: var(--maroon);">Payment</span>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--bg-slate); border: 2px solid var(--border-slate); color: var(--text-slate-400); display: flex; justify-content: center; align-items: center; font-weight: 900;">4</div>
            <span style="font-weight: 700; color: var(--text-slate-400);">Confirmation</span>
        </div>
    </div>

    <div style="max-width: 600px; margin: 0 auto; text-align: center; background: var(--white); border-radius: 1rem; border: 1px solid var(--border-slate); padding: 4rem 3rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
        <div style="width: 80px; height: 80px; background: #fef08a; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem auto; color: #854d0e;">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        
        <h1 style="font-size: 2rem; font-weight: 900; margin: 0 0 1rem 0; color: var(--text-slate-900);">Pending Balance</h1>
        <p style="font-size: 1rem; color: var(--text-slate-600); line-height: 1.6; margin-bottom: 2.5rem;">
            Your curriculum review has been logged. To finalize your enrollment and secure your schedule, please proceed to the <strong>Cashier's Office (Ground Floor, Admin Bldg)</strong> to settle your outstanding assessment balance.
        </p>
        
        <a href="/spartan_portal_php/dashboard/" class="form-submit" style="display: inline-block; width: 100%; max-width: 300px; text-decoration: none;">RETURN TO DASHBOARD</a>
    </div>

</main>
</div>
</body>
</html>
