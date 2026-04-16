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

    <div style="margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0; color: #064e3b;">Program Curriculum</h1>
            <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Official Academic Roadmap & Prerequisite Checklist</p>
        </div>
        <button class="form-submit" style="margin: 0; background: #059669; display: flex; align-items: center; gap: 0.5rem;" onclick="window.print()">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
            Print Checklist
        </button>
    </div>

    <!-- Curriculum Engine Demo -->
    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
        
        <!-- FIRST YEAR -->
        <div class="dash-card">
            <h2 style="font-size: 1.1rem; font-weight: 900; margin: 0 0 1rem 0; color: #064e3b; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem;">FIRST YEAR</h2>
            
            <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; margin-bottom: 2rem;">
                <thead style="background: #f8fafc; color: var(--text-slate-600); text-align: left;">
                    <tr>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase;">Code</th>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase;">Descriptive Title</th>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase; text-align: center;">Units</th>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase;">Prerequisite</th>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid var(--border-slate);">
                        <td style="padding: 0.75rem; font-weight: 700;">CS 111</td>
                        <td style="padding: 0.75rem;">Computer Programming 1</td>
                        <td style="padding: 0.75rem; text-align: center; font-weight: 900;">3</td>
                        <td style="padding: 0.75rem; color: var(--text-slate-500); font-size: 0.75rem;">None</td>
                        <td style="padding: 0.75rem; text-align: center;"><span style="color: #059669; font-weight: 900;">PASSED</span></td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-slate);">
                        <td style="padding: 0.75rem; font-weight: 700;">IT 111</td>
                        <td style="padding: 0.75rem;">Introduction to Computing</td>
                        <td style="padding: 0.75rem; text-align: center; font-weight: 900;">3</td>
                        <td style="padding: 0.75rem; color: var(--text-slate-500); font-size: 0.75rem;">None</td>
                        <td style="padding: 0.75rem; text-align: center;"><span style="color: #059669; font-weight: 900;">PASSED</span></td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-slate);">
                        <td style="padding: 0.75rem; font-weight: 700;">GE 1</td>
                        <td style="padding: 0.75rem;">Understanding the Self</td>
                        <td style="padding: 0.75rem; text-align: center; font-weight: 900;">3</td>
                        <td style="padding: 0.75rem; color: var(--text-slate-500); font-size: 0.75rem;">None</td>
                        <td style="padding: 0.75rem; text-align: center;"><span style="color: var(--maroon); font-weight: 900;">ACTIVE</span></td>
                    </tr>
                </tbody>
            </table>

            <h2 style="font-size: 1.1rem; font-weight: 900; margin: 0 0 1rem 0; color: #064e3b; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem;">SECOND YEAR</h2>
            <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; opacity: 0.6;">
                <thead style="background: #f8fafc; color: var(--text-slate-600); text-align: left;">
                    <tr>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase;">Code</th>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase;">Descriptive Title</th>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase; text-align: center;">Units</th>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase;">Prerequisite</th>
                        <th style="padding: 0.75rem; font-weight: 900; text-transform: uppercase; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid var(--border-slate);">
                        <td style="padding: 0.75rem; font-weight: 700;">CS 211</td>
                        <td style="padding: 0.75rem;">Data Structures and Algorithms</td>
                        <td style="padding: 0.75rem; text-align: center; font-weight: 900;">3</td>
                        <td style="padding: 0.75rem; font-size: 0.75rem; font-weight: 700;">CS 111</td>
                        <td style="padding: 0.75rem; text-align: center;"><span style="color: var(--text-slate-400); font-weight: 900;">LOCKED</span></td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-slate);">
                        <td style="padding: 0.75rem; font-weight: 700;">CS 212</td>
                        <td style="padding: 0.75rem;">Object Oriented Programming</td>
                        <td style="padding: 0.75rem; text-align: center; font-weight: 900;">3</td>
                        <td style="padding: 0.75rem; font-size: 0.75rem; font-weight: 700;">CS 111</td>
                        <td style="padding: 0.75rem; text-align: center;"><span style="color: var(--text-slate-400); font-weight: 900;">LOCKED</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</main>
</div>
</body>
</html>
