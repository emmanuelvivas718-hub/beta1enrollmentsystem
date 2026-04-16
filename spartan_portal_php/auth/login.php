<?php
require_once '../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sr_code = trim($_POST['sr_code'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($sr_code) || empty($password)) {
        $error = "Please enter SR-Code and Password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE sr_code = ? OR email = ?");
        $stmt->execute([$sr_code, $sr_code]); // Check either sr_code or email
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            
            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../dashboard/index.php");
            }
            exit;
        } else {
            $error = "Invalid SR-Code or password.";
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<style>
    /* Absolute Split-Screen Takeover */
    .navbar, .footer { display: none !important; }
    body, html { margin: 0; padding: 0; overflow-x: hidden; height: 100%; }
    
    .split-portal {
        display: flex; min-height: 100vh; width: 100%; background: var(--bg-slate);
    }
    
    /* Left Hemisphere: Branding */
    .portal-brand-side {
        width: 45%;
        background: linear-gradient(135deg, var(--maroon) 0%, #450a0a 100%);
        display: flex; flex-direction: column; justify-content: center; align-items: center;
        position: relative; overflow: hidden;
        color: white; padding: 4rem; text-align: center;
    }
    
    /* Radial abstract overlay */
    .portal-brand-side::after {
        content: ''; position: absolute; inset: 0; background-image: radial-gradient(circle at center, rgba(255,215,0,0.08) 0%, transparent 60%); pointer-events: none;
    }
    
    .portal-brand-side img { width: 15vw; max-width: 180px; filter: drop-shadow(0 15px 25px rgba(0,0,0,0.3)); margin-bottom: 2.5rem; border-radius: 50%; border: 3px solid rgba(255,215,0,0.2); animation: floatSync 6s ease-in-out infinite; }
    @keyframes floatSync { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
    
    .portal-brand-side h1 { font-size: 3.5rem; font-weight: 900; line-height: 1; margin: 0 0 1rem 0; text-transform: uppercase; letter-spacing: -2px; }
    .portal-brand-side p { font-size: 1rem; opacity: 0.8; font-weight: 500; max-width: 400px; line-height: 1.6; }
    
    /* Right Hemisphere: Interaction UI */
    .portal-form-side {
        width: 55%; display: flex; align-items: center; justify-content: center;
        padding: 4rem; position: relative;
    }
    
    .portal-form-wrapper {
        width: 100%; max-width: 450px; background: var(--white); padding: 3.5rem; border-radius: 1.5rem;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.05); border: 1px solid var(--border-slate);
        animation: slideLeft 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards; opacity: 0; transform: translateX(30px);
    }
    @keyframes slideLeft { to { opacity: 1; transform: translateX(0); } }
    
    /* Mobile Responsive Logic */
    @media (max-width: 1024px) {
        .portal-brand-side { display: none; }
        .portal-form-side { width: 100%; padding: 1.5rem; }
        .portal-form-wrapper { padding: 2.5rem; box-shadow: 0 15px 30px -10px rgba(0,0,0,0.1); }
    }
</style>

<div class="split-portal">
    <!-- Immersive Left Branding Array -->
    <div class="portal-brand-side">
        <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="Batangas State University">
        <h1>Red Spartan<br>Network</h1>
        <p>The centralized academic telemetry ecosystem governing records, enrollments, and university data streams.</p>
    </div>

    <!-- Right Gateway Array -->
    <div class="portal-form-side">
        <a href="/spartan_portal_php/" style="position: absolute; top: 2rem; right: 2rem; color: var(--text-slate-400); font-weight: 900; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; display:flex; align-items:center; gap:0.5rem; transition: color 0.2s;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg> Return to Protocol Hub
        </a>

        <div class="portal-form-wrapper">
            <h2 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.25rem 0; letter-spacing: -1px; color: var(--text-slate-900);">Portal Login</h2>
            <p style="color: var(--text-slate-500); font-size: 0.85rem; font-weight: 500; margin: 0 0 2.5rem 0;">Secure authentication gateway.</p>

            <?php if ($error): ?>
                <div class="alert-error" style="margin-bottom: 2rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group" style="margin-bottom: 2rem;">
                    <label class="form-label" style="font-size:0.7rem; color:var(--text-slate-500);">SR-Code / Authorization ID</label>
                    <input type="text" name="sr_code" class="form-input" style="font-size: 1rem; padding: 1rem 1.25rem;" required placeholder="21-04512">
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom: 0.375rem;">
                        <label class="form-label" style="margin-bottom:0; font-size:0.7rem; color:var(--text-slate-500);">Data Key</label>
                        <a href="#" style="font-size: 0.65rem; font-weight: 900; text-transform: uppercase; color: var(--text-slate-400); letter-spacing: 0.5px; transition: color 0.2s;">Recover Key?</a>
                    </div>
                    <input type="password" name="password" class="form-input" style="font-size: 1rem; padding: 1rem 1.25rem;" required placeholder="••••••••">
                </div>

                <button type="submit" class="form-submit" style="margin-top: 1rem; padding: 1.25rem; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 1px;">Initialize Link</button>
            </form>

            <div style="margin-top: 2.5rem; text-align: center;">
                <p style="font-size: 0.8rem; font-weight: 700; color: var(--text-slate-500);">
                    No existing registry? <a href="register.php" style="color: var(--maroon); font-weight: 900; padding-bottom: 2px; border-bottom: 2px solid rgba(227,24,55,0.2); transition: border-color 0.2s;">Create Clearance Level</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
