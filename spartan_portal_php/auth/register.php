<?php
require_once '../includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $birthday = trim($_POST['birthday'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $sr_code = trim($_POST['sr_code'] ?? '');
    $campus = trim($_POST['campus'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'student';

    // Basic Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($sr_code)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR sr_code = ?");
        $stmt->execute([$email, $sr_code]);
        if ($stmt->fetch()) {
            $error = "A user with this Email or SR-Code already exists.";
        } else {
            // Insert user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (first_name, middle_name, last_name, birthday, gender, sr_code, campus, email, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            try {
                $insert->execute([$first_name, $middle_name, $last_name, $birthday, $gender, $sr_code, $campus, $email, $hashed, $role]);
                $success = "Account created successfully! You can now sign in.";
            } catch (PDOException $e) {
                $error = "Registration failed. Please try again later.";
            }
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
        position: fixed; inset: 0 auto 0 0; overflow: hidden; /* Fix branding for scrollable form */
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
        width: 55%; margin-left: 45%; padding: 4rem; position: relative;
        display: flex; flex-direction: column; justify-content: center; min-height: 100vh;
    }
    
    .portal-form-wrapper {
        width: 100%; max-width: 600px; background: var(--white); padding: 3.5rem; border-radius: 1.5rem;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.05); border: 1px solid var(--border-slate);
        animation: slideLeft 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards; opacity: 0; transform: translateX(30px);
        margin: 0 auto;
    }
    @keyframes slideLeft { to { opacity: 1; transform: translateX(0); } }
    
    /* Mobile Responsive Logic */
    @media (max-width: 1024px) {
        .portal-brand-side { display: none; }
        .portal-form-side { width: 100%; margin-left: 0; padding: 1.5rem; }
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
        <div style="position: absolute; top: 2rem; right: 2rem; display: flex; gap: 1.5rem; align-items: center;">
            <a href="login.php" style="color: var(--text-slate-500); font-weight: 700; font-size: 0.85rem; transition: color 0.2s;">Existing Protocol? Sign In</a>
            <a href="/spartan_portal_php/" style="color: var(--text-slate-400); font-weight: 900; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; display:flex; align-items:center; gap:0.5rem; transition: color 0.2s;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg> Home
            </a>
        </div>

        <div class="portal-form-wrapper">
            <h2 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.25rem 0; letter-spacing: -1px; color: var(--text-slate-900);">Generate Clearance</h2>
            <p style="color: var(--text-slate-500); font-size: 0.85rem; font-weight: 500; margin: 0 0 2.5rem 0;">Establish a new secure profile within the Spartan Portal architecture.</p>

            <?php if ($error): ?>
                <div class="alert-error" style="margin-bottom: 2rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert-success" style="margin-bottom: 2rem; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2); color: #047857;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label">First Name *</label>
                        <input type="text" name="first_name" class="form-input" required placeholder="Juan">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-input" placeholder="Santos">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name *</label>
                        <input type="text" name="last_name" class="form-input" required placeholder="Dela Cruz">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Birthday *</label>
                        <input type="date" name="birthday" class="form-input" required style="font-family: inherit;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gender *</label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Prefer not to say">Prefer not to say</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">SR-Code *</label>
                        <input type="text" name="sr_code" class="form-input" required placeholder="21-04512">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Campus Area *</label>
                        <select name="campus" class="form-select" required>
                            <option value="Alangilan">Alangilan</option>
                            <option value="Pablo Borbon">Pablo Borbon</option>
                            <option value="ARASOF-Nasugbu">ARASOF-Nasugbu</option>
                            <option value="Lipa">Lipa</option>
                            <option value="Malvar">Malvar</option>
                            <option value="JPLPC-Malvar">JPLPC-Malvar</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2" style="margin-bottom: 2rem;">
                    <div class="form-group">
                        <label class="form-label">Network Email *</label>
                        <input type="email" name="email" class="form-input" required placeholder="student@g.batstate-u.edu.ph">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Security Role *</label>
                        <select name="role" class="form-select" required>
                            <option value="student" selected>Student</option>
                            <option value="faculty">Faculty</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Security Key *</label>
                        <input type="password" name="password" class="form-input" required minlength="8" placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Validate Security Key *</label>
                        <input type="password" name="confirm_password" class="form-input" required minlength="8" placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="form-submit" style="margin-top: 1rem; padding: 1.25rem; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 1px;">Initialize Data Profile</button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
