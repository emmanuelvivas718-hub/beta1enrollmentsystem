<?php 
require_once '../../includes/db.php';
// session_start() is already called in db.php & sidebar.php handles auth check

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch fresh user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

$is_locked = (bool)$user_data['is_profile_locked'];

// Fetch any pending request
$req_stmt = $pdo->prepare("SELECT * FROM profile_requests WHERE user_id = ? AND status = 'pending' ORDER BY created_at DESC LIMIT 1");
$req_stmt->execute([$user_id]);
$pending_req = $req_stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Safety check just in case
    if ($action === 'save_profile' && !$is_locked) {
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $birthday = trim($_POST['birthday'] ?? '');
        $campus = trim($_POST['campus'] ?? '');
        
        // Handle strict one-time photo upload
        $photo_path = $user_data['profile_photo']; // default to existing
        if (empty($user_data['profile_photo']) && isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../uploads/profiles/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $tmp_name = $_FILES['profile_photo']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($file_ext, $allowed_ext)) {
                $new_filename = 'id_' . $user_id . '_' . time() . '.' . $file_ext;
                if (move_uploaded_file($tmp_name, $upload_dir . $new_filename)) {
                    $photo_path = '/spartan_portal_php/uploads/profiles/' . $new_filename;
                }
            } else {
                $error = "Invalid image format. Use JPG or PNG.";
            }
        }
        
        if (empty($error)) {
            $upd = $pdo->prepare("UPDATE users SET first_name=?, last_name=?, birthday=?, campus=?, profile_photo=? WHERE id=?");
            if ($upd->execute([$first_name, $last_name, $birthday, $campus, $photo_path, $user_id])) {
                $success = "Profile updated successfully.";
                // Refresh data
                $stmt->execute([$user_id]);
                $user_data = $stmt->fetch();
                $_SESSION['first_name'] = $first_name; // update session
            } else {
                $error = "Failed to update profile.";
            }
        }
    } 
    elseif ($action === 'lock_profile' && !$is_locked) {
        // Just set is_profile_locked = 1
        $upd = $pdo->prepare("UPDATE users SET is_profile_locked=1 WHERE id=?");
        if ($upd->execute([$user_id])) {
            $success = "Profile has been locked. Future edits require Admin approval.";
            $is_locked = true;
        } else {
            $error = "Failed to lock profile.";
        }
    }
    elseif ($action === 'request_modification' && $is_locked) {
        $requested_data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'birthday' => trim($_POST['birthday'] ?? ''),
            'campus' => trim($_POST['campus'] ?? '')
        ];
        
        $json_data = json_encode($requested_data);
        
        // If they already have a pending request, we'll update it instead of making duplicates
        if ($pending_req) {
            $upd_req = $pdo->prepare("UPDATE profile_requests SET requested_data=? WHERE id=?");
            if ($upd_req->execute([$json_data, $pending_req['id']])) {
                $success = "Modification request updated and is pending admin approval.";
            }
        } else {
            $ins_req = $pdo->prepare("INSERT INTO profile_requests (user_id, requested_data) VALUES (?, ?)");
            if ($ins_req->execute([$user_id, $json_data])) {
                $success = "Modification request submitted to the administration office.";
                $pending_req = true; // flag to show alert
            }
        }
    }
}
?>

<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;">
    <div style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Account</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Manage your official student biometric and profile information</p>
    </div>

    <?php if ($success): ?>
        <div class="alert-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert-error">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($pending_req): ?>
        <div style="background-color: #fef08a; border: 1px solid #eab308; color: #854d0e; padding: 1rem; border-radius: 1rem; font-size: 0.875rem; font-weight: 900; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem;">
            ⚠️ You currently have a pending profile modification request waiting for Admin review.
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <!-- Left Col: Form -->
        <div class="dash-card">
            <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Personal Details</h2>
            
            <form method="POST" action="index.php" id="profile-form" enctype="multipart/form-data">
                <input type="hidden" name="action" id="form-action" value="<?php echo $is_locked ? 'request_modification' : 'save_profile'; ?>">
                
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-input profile-input" required value="<?php echo htmlspecialchars($user_data['first_name']); ?>" <?php echo $is_locked ? 'disabled' : ''; ?>>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-input profile-input" placeholder="(Optional)" value="<?php echo isset($user_data['middle_name']) ? htmlspecialchars($user_data['middle_name']) : ''; ?>" <?php echo $is_locked ? 'disabled' : ''; ?>>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-input profile-input" required value="<?php echo htmlspecialchars($user_data['last_name']); ?>" <?php echo $is_locked ? 'disabled' : ''; ?>>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Birthday</label>
                        <input type="date" name="birthday" class="form-input profile-input" required value="<?php echo htmlspecialchars($user_data['birthday']); ?>" <?php echo $is_locked ? 'disabled' : ''; ?>>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Campus</label>
                        <select name="campus" class="form-select profile-input" required <?php echo $is_locked ? 'disabled' : ''; ?>>
                            <?php 
                            $campuses = ['Alangilan', 'Pablo Borbon', 'ARASOF-Nasugbu', 'Lipa', 'Malvar', 'JPLPC-Malvar'];
                            foreach($campuses as $camp) {
                                $sel = $user_data['campus'] == $camp ? 'selected' : '';
                                echo "<option value='$camp' $sel>$camp</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">SR-Code (Cannot be changed)</label>
                    <input type="text" class="form-input" disabled value="<?php echo htmlspecialchars($user_data['sr_code']); ?>" style="background: #e2e8f0;">
                </div>

                <div class="form-group">
                    <label class="form-label">Email (Cannot be changed)</label>
                    <input type="email" class="form-input" disabled value="<?php echo htmlspecialchars($user_data['email']); ?>" style="background: #e2e8f0;">
                </div>

                <div class="form-group" style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-slate);">
                    <h3 style="font-size: 1.125rem; font-weight: 900; margin: 0 0 1rem 0;">Official Identification Photo</h3>
                    <?php if (empty($user_data['profile_photo'])): ?>
                        <div style="background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 0.75rem; padding: 2rem; text-align: center;">
                            <p style="color: var(--text-slate-600); font-size: 0.875rem; font-weight: 500; margin: 0 0 1rem 0;">You have not registered an official profile picture yet. Please upload one now. <br><strong style="color:var(--maroon);">WARNING: Once submitted, it cannot be changed online.</strong></p>
                            <input type="file" name="profile_photo" accept="image/png, image/jpeg, image/webp" class="profile-input" style="display: block; margin: 0 auto; color: var(--text-slate-900);" <?php echo $is_locked ? 'disabled' : ''; ?>>
                        </div>
                    <?php else: ?>
                        <div style="display: flex; gap: 1.5rem; align-items: center; background: #f8fafc; padding: 1rem; border-radius: 0.75rem; border: 1px solid var(--border-slate);">
                            <img src="<?php echo htmlspecialchars($user_data['profile_photo']); ?>" alt="Profile Biometrics" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border-slate);">
                            <div>
                                <p style="font-weight: 700; margin: 0 0 0.25rem 0; color: #16a34a; display: flex; align-items: center; gap: 0.25rem;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg> Biometrics Locked</p>
                                <p style="font-size: 0.8rem; color: var(--text-slate-500); margin: 0;">To change your official identification photo, please visit the Administration Office in person.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Form Buttons logic -->
                <?php if (!$is_locked): ?>
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <button type="submit" class="form-submit" style="margin: 0; flex: 1;" onclick="document.getElementById('form-action').value='save_profile';">SAVE CHANGES</button>
                        <button type="button" class="form-submit" style="margin: 0; flex: 1; background: var(--border-slate); color: var(--maroon);" onclick="if(confirm('Are you sure? Once locked, you will need admin permission to edit your profile.')){ document.getElementById('form-action').value='lock_profile'; document.getElementById('profile-form').submit(); }">FINALIZE & LOCK INFO</button>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-slate-500); margin-top: 1rem;">* Since your account is new, you can edit your info. Make sure to lock it when you are done.</p>
                <?php else: ?>
                    <div id="locked-state-btns" style="margin-top: 2rem;">
                        <button type="button" class="form-submit" style="margin: 0; background: var(--border-slate); color: var(--text-slate-900);" onclick="enableEditMode()">REQUEST MODIFICATION</button>
                        <p style="font-size: 0.75rem; color: var(--text-slate-500); margin-top: 1rem;">* Your profile is locked. You must request modification from an administrator.</p>
                    </div>

                    <div id="edit-state-btns" style="margin-top: 2rem; display: none;">
                        <button type="submit" class="form-submit" style="margin: 0;">SUBMIT REQUEST TO ADMIN</button>
                        <p style="font-size: 0.75rem; color: var(--text-slate-500); margin-top: 1rem;">* This will not change your profile immediately. The admin must review your request.</p>
                    </div>

                    <script>
                        function enableEditMode() {
                            document.querySelectorAll('.profile-input').forEach(el => el.disabled = false);
                            document.getElementById('locked-state-btns').style.display = 'none';
                            document.getElementById('edit-state-btns').style.display = 'block';
                        }
                    </script>
                <?php endif; ?>
            </form>
        </div>

        <!-- Right Col: Profile Status -->
        <div>
            <div class="dash-card" style="position: sticky; top: 6rem;">
                <h2 style="font-size: 1.25rem; font-weight: 900; margin: 0 0 1rem 0;">Profile Status</h2>
                <div style="display: flex; gap: 0.75rem; align-items: center; border-bottom: 1px solid var(--border-slate); padding-bottom: 1rem; margin-bottom: 1rem;">
                    <?php if($is_locked): ?>
                        <div style="width: 2rem; height: 2rem; border-radius: 50%; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center;">🔒</div>
                        <div>
                            <p style="font-weight: 900; margin: 0;">Locked</p>
                            <p style="font-size: 0.75rem; color: var(--text-slate-500); margin: 0;">Requires Admin Auth</p>
                        </div>
                    <?php else: ?>
                        <div style="width: 2rem; height: 2rem; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center;">🔓</div>
                        <div>
                            <p style="font-weight: 900; margin: 0;">Unlocked</p>
                            <p style="font-size: 0.75rem; color: var(--text-slate-500); margin: 0;">Freely editable</p>
                        </div>
                    <?php endif; ?>
                </div>

                <p style="font-size: 0.75rem; font-weight: 500; color: var(--text-slate-600); margin: 0;">
                    To maintain database security across the Red Spartan monolith, all established profiles undergo strict version control. New profiles are given a grace period to properly input their biometrics before being locked into the ledger.
                </p>
            </div>
        </div>
    </div>
</main>
</div>
</body>
</html>
