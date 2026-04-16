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
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0; color: #1e3a8a;">Scholarships & Grants</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Manage your financial assistance and university endowments</p>
    </div>

    <!-- Active Grants Panel -->
    <div class="dash-card" style="border-left: 4px solid #2563eb; margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 900; margin: 0; color: var(--text-slate-900);">Active Scholarships</h2>
            <span style="background: #dbeafe; color: #1e40af; font-size: 0.75rem; font-weight: 900; padding: 0.25rem 0.75rem; border-radius: 100px;">A.Y. 2024-2025</span>
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.5rem; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; gap: 1.5rem; align-items: center;">
                <div style="width: 50px; height: 50px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 900; margin: 0 0 0.25rem 0; color: #1e3a8a;">Free Higher Education (FHE) Act</h3>
                    <p style="font-size: 0.85rem; color: var(--text-slate-600); margin: 0; font-weight: 500;">Republic Act No. 10931 Universal Access Form</p>
                </div>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 0.75rem; font-weight: 900; color: #16a34a; text-transform: uppercase; margin: 0 0 0.25rem 0;">100% Tuition Subsidy</p>
                <p style="font-size: 0.7rem; color: var(--text-slate-500); margin: 0;">Verified by OSAS</p>
            </div>
        </div>
    </div>

    <!-- Application History -->
    <h2 style="font-size: 1.1rem; font-weight: 900; margin: 0 0 1rem 0; color: var(--text-slate-900);">Application History</h2>
    <table style="width: 100%; border-collapse: collapse; background: var(--white); border-radius: 0.75rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); font-size: 0.85rem;">
        <thead style="background: var(--bg-slate); text-align: left;">
            <tr>
                <th style="padding: 1rem; font-weight: 900; color: var(--text-slate-600); text-transform: uppercase;">Grant Title</th>
                <th style="padding: 1rem; font-weight: 900; color: var(--text-slate-600); text-transform: uppercase;">Date Filed</th>
                <th style="padding: 1rem; font-weight: 900; color: var(--text-slate-600); text-transform: uppercase;">Status</th>
                <th style="padding: 1rem; font-weight: 900; color: var(--text-slate-600); text-transform: uppercase;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-top: 1px solid var(--border-slate);">
                <td style="padding: 1rem; font-weight: 700;">CHED Merit Scholarship Program (CMSP)</td>
                <td style="padding: 1rem; color: var(--text-slate-600);">Aug 14, 2024</td>
                <td style="padding: 1rem;">
                    <span style="background: #fef08a; color: #854d0e; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.7rem; font-weight: 900;">Evaluation Phase</span>
                </td>
                <td style="padding: 1rem;">
                    <a href="#" style="color: #2563eb; text-decoration: none; font-weight: 700; font-size: 0.8rem;">View Documents</a>
                </td>
            </tr>
            <tr style="border-top: 1px solid var(--border-slate);">
                <td style="padding: 1rem; font-weight: 700;">Alangilan Campus Academic Grant</td>
                <td style="padding: 1rem; color: var(--text-slate-600);">Jul 02, 2023</td>
                <td style="padding: 1rem;">
                    <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.7rem; font-weight: 900;">Approved</span>
                </td>
                <td style="padding: 1rem;">
                    <span style="color: var(--text-slate-400); font-size: 0.8rem; font-weight: 500;">Archived</span>
                </td>
            </tr>
        </tbody>
    </table>

</main>
</div>
</body>
</html>
