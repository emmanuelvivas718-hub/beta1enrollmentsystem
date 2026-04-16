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

    <!-- Emulated PDF Document Wrapper -->
    <div style="background: #1e293b; border-radius: 1rem; overflow: hidden; height: calc(100vh - 120px); display: flex; flex-direction: column; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);">
        
        <!-- Viewer Toolbar -->
        <div style="background: #0f172a; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; color: white;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #fde047;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                <span style="font-weight: 700; font-size: 0.9rem; font-family: monospace;">BSU_Student_Handbook_Revised.pdf</span>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button style="background: transparent; border: none; color: white; cursor: pointer; opacity: 0.7;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                </button>
                <button style="background: transparent; border: none; color: white; cursor: pointer; opacity: 0.7;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                </button>
            </div>
        </div>

        <!-- Document Viewport -->
        <div style="flex: 1; overflow-y: auto; display: flex; justify-content: center; padding: 2rem; background: #334155;">
            
            <!-- Page Emulator Matrix -->
            <div style="display: flex; flex-direction: column; gap: 2rem; width: 100%; max-width: 800px;">
                
                <!-- Page 1 Cover -->
                <div style="background: #fff; width: 100%; min-height: 1000px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.5); padding: 4rem; position: relative;">
                    <div style="border: 4px solid var(--maroon); height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem; text-align: center;">
                        <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="BSU" style="width: 150px; height: 150px; margin-bottom: 2rem;">
                        <h1 style="font-size: 2.5rem; font-weight: 900; color: #b91c1c; margin: 0 0 1rem 0; font-family: 'Times New Roman', Times, serif; text-transform: uppercase;">Batangas State University</h1>
                        <h2 style="font-size: 1.25rem; font-weight: 900; color: var(--text-slate-900); margin: 0 0 4rem 0; text-transform: uppercase;">The National Engineering University</h2>
                        
                        <div style="background: #fde047; padding: 1rem 3rem; transform: skewX(-15deg); margin-bottom: 4rem;">
                            <h3 style="font-size: 2rem; font-weight: 900; margin: 0; color: #854d0e; transform: skewX(15deg);">STUDENT HANDBOOK</h3>
                        </div>

                        <p style="font-size: 1rem; font-weight: 700; color: var(--text-slate-600); margin: 0; text-transform: uppercase;">Revised Edition 2024</p>
                    </div>
                </div>

                <!-- Page 2 Table of Contents -->
                <div style="background: #fff; width: 100%; min-height: 1000px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.5); padding: 4rem;">
                    <h2 style="font-size: 1.5rem; font-weight: 900; color: #000; margin: 0 0 2rem 0; text-transform: uppercase; border-bottom: 2px solid #000; padding-bottom: 0.5rem;">Table of Contents</h2>
                    
                    <div style="display: flex; flex-direction: column; gap: 1rem; font-family: monospace; font-size: 1.1rem; color: #333;">
                        <div style="display: flex; justify-content: space-between;">
                            <span>Article I: University Vision, Mission, and Core Values</span>
                            <span>p. 1</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Article II: Admission and Registration</span>
                            <span>p. 5</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Article III: Academic Regulations and Scholarships</span>
                            <span>p. 12</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Article IV: Student Codes of Conduct and Discipline</span>
                            <span>p. 34</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Article V: Athletics and Extra-Curricular Engagements</span>
                            <span>p. 50</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</main>
</div>
</body>
</html>
