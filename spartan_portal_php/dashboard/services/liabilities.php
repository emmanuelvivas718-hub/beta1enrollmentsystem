<?php
require_once '../../includes/db.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../../auth/login.php"); exit; }
$current_page = 'services';
?>
<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s forwards; padding-top: 1.5rem;">
    <!-- Back Navigation -->
    <a href="/spartan_portal_php/dashboard/services/" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--text-slate-500); text-decoration: none; font-weight: 700; font-size: 0.85rem; margin-bottom: 1.5rem; transition: color 0.2s;" onmouseover="this.style.color='var(--maroon)';" onmouseout="this.style.color='var(--text-slate-500)';">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Back to University Services Hub
    </a>

    <div style="margin-bottom: 2.5rem;">
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0; color: #9d174d;">Clearance & Liabilities</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Resolve academic, financial, or property accountabilities</p>
    </div>

    <!-- Overall Clearance Status Banner -->
    <div style="background: #fdf2f8; border: 1px solid #fbcfe8; border-radius: 1rem; padding: 2rem; margin-bottom: 2rem; display: flex; gap: 2rem; align-items: center;">
        <div style="width: 80px; height: 80px; background: #fce7f3; color: #db2777; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 900; color: #9d174d; margin: 0 0 0.25rem 0;">Clearance Suspended</h2>
            <p style="font-size: 0.9rem; color: #be185d; font-weight: 500; margin: 0;">You have active liabilities blocking the release of official documents. Please resolve the issues listed below with their respective departments.</p>
        </div>
    </div>

    <!-- Liabilities Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        
        <!-- Active Liability 1 -->
        <div class="dash-card" style="border-left: 4px solid #db2777;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 900; color: var(--text-slate-900); margin: 0;">Library Services</h3>
                <span style="background: #fdf2f8; color: #db2777; font-size: 0.65rem; font-weight: 900; padding: 0.25rem 0.5rem; border-radius: 100px; text-transform: uppercase;">Uncleared</span>
            </div>
            <p style="font-size: 0.85rem; font-weight: 500; color: var(--text-slate-600); margin: 0 0 1.5rem 0;">Unreturned Book: "Introduction to Algorithms, 3rd Edition". Due date was Oct 15.</p>
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); padding-top: 1rem; border-top: 1px solid var(--border-slate);">
                📍 Go to: Alangilan Campus Library
            </div>
        </div>

        <!-- Active Liability 2 -->
        <div class="dash-card" style="border-left: 4px solid #db2777;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 900; color: var(--text-slate-900); margin: 0;">Laboratory Custodian</h3>
                <span style="background: #fdf2f8; color: #db2777; font-size: 0.65rem; font-weight: 900; padding: 0.25rem 0.5rem; border-radius: 100px; text-transform: uppercase;">Uncleared</span>
            </div>
            <p style="font-size: 0.85rem; font-weight: 500; color: var(--text-slate-600); margin: 0 0 1.5rem 0;">Broken or unreturned Multimeter (Asset Tag: EE-2091). Please settle replacement fee.</p>
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); padding-top: 1rem; border-top: 1px solid var(--border-slate);">
                📍 Go to: CEA Building, Rm 302
            </div>
        </div>

        <!-- Cleared Department -->
        <div class="dash-card" style="border-left: 4px solid #16a34a; opacity: 0.6;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 900; color: var(--text-slate-900); margin: 0;">Accounting Office</h3>
                <span style="background: #dcfce7; color: #166534; font-size: 0.65rem; font-weight: 900; padding: 0.25rem 0.5rem; border-radius: 100px; text-transform: uppercase;">Cleared</span>
            </div>
            <p style="font-size: 0.85rem; font-weight: 500; color: var(--text-slate-600); margin: 0 0 1.5rem 0;">No active financial dues. Tuition and miscellaneous arrays are fully synchronized.</p>
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); padding-top: 1rem; border-top: 1px solid var(--border-slate);">
                Verified: Jan 12, 2024
            </div>
        </div>

    </div>

</main>
</div>
</body>
</html>
