<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /spartan_portal_php/dashboard");
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $req_id = $_POST['request_id'] ?? 0;

    // Fetch the request
    $stmt = $pdo->prepare("SELECT * FROM profile_requests WHERE id = ? AND status = 'pending'");
    $stmt->execute([$req_id]);
    $req = $stmt->fetch();

    if ($req) {
        if ($action === 'approve') {
            $data = json_decode($req['requested_data'], true);
            if ($data) {
                try {
                    $pdo->beginTransaction();
                    $upd_user = $pdo->prepare("UPDATE users SET first_name=?, last_name=?, birthday=?, campus=? WHERE id=?");
                    $upd_user->execute([$data['first_name'], $data['last_name'], $data['birthday'], $data['campus'], $req['user_id']]);
                    
                    $upd_req = $pdo->prepare("UPDATE profile_requests SET status = 'approved' WHERE id = ?");
                    $upd_req->execute([$req_id]);
                    $pdo->commit();
                    $success = "Modification request approved and profile updated.";
                } catch(PDOException $e) {
                    $pdo->rollBack();
                    $error = "Database error updating profile.";
                }
            } else {
                $error = "Invalid JSON data in request.";
            }
        } elseif ($action === 'reject') {
            $upd_req = $pdo->prepare("UPDATE profile_requests SET status = 'rejected' WHERE id = ?");
            if ($upd_req->execute([$req_id])) {
                $success = "Modification request rejected.";
            } else {
                $error = "Failed to reject request.";
            }
        }
    } else {
        $error = "Invalid or already processed request.";
    }
}

// Fetch all pending requests
$stmt = $pdo->query("SELECT pr.*, u.first_name, u.last_name, u.sr_code, u.campus FROM profile_requests pr JOIN users u ON pr.user_id = u.id WHERE pr.status = 'pending' ORDER BY pr.created_at DESC");
$pending_requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Requests | Spartan Portal Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/spartan_portal_php/css/style.css">
    <style>
        body { padding-top: 6rem; background-color: var(--bg-slate); }
        .navbar { background-color: var(--white) !important; border-bottom: 1px solid var(--border-slate); }
    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="dashboard-container" style="max-width: 1000px; margin: 0 auto;">
    <div style="margin-bottom: 3rem; display: flex; align-items: center; gap: 1rem;">
        <a href="/spartan_portal_php/admin/index.php" style="background: var(--white); padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; color: var(--text-slate-600); font-weight: 900; border: 1px solid var(--border-slate);">← Back</a>
        <div>
            <h1 style="font-size: 2rem; font-weight: 900; margin: 0 0 0.25rem 0;">Profile Modification Requests</h1>
            <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Review student requests to unlock their profile information.</p>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert-success" style="margin-bottom: 2rem;">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert-error" style="margin-bottom: 2rem;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <?php if (count($pending_requests) === 0): ?>
            <div class="dash-card" style="text-align: center; padding: 4rem 2rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
                <h3 style="font-size: 1.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">No Pending Requests</h3>
                <p style="color: var(--text-slate-600); margin: 0;">All requests have been reviewed.</p>
            </div>
        <?php else: ?>
            <?php foreach ($pending_requests as $req): 
                $data = json_decode($req['requested_data'], true);
            ?>
            <div class="dash-card">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-slate); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <p style="font-weight: 900; font-size: 1.25rem; margin: 0;"><?php echo htmlspecialchars($req['first_name'] . ' ' . $req['last_name']); ?></p>
                        <p style="font-size: 0.875rem; color: var(--text-slate-500); margin: 0.25rem 0 0 0;">SR Code: <span style="font-weight: 900; color: var(--maroon);"><?php echo htmlspecialchars($req['sr_code']); ?></span></p>
                    </div>
                    <div>
                        <p style="font-size: 0.75rem; color: var(--text-slate-500); margin: 0 0 0.25rem 0;">Requested At</p>
                        <p style="font-size: 0.875rem; font-weight: 900; margin: 0;"><?php echo htmlspecialchars(date('M d, Y h:i A', strtotime($req['created_at']))); ?></p>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div style="background: #f8fafc; padding: 1.5rem; border-radius: 0.5rem; border: 1px solid var(--border-slate);">
                        <p style="font-size: 0.75rem; font-weight: 900; color: var(--text-slate-500); text-transform: uppercase; margin: 0 0 1rem 0;">Requested Changes</p>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                            <?php foreach($data as $key => $val): ?>
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="font-size: 0.875rem; color: var(--text-slate-600);"><?php echo ucwords(str_replace('_', ' ', $key)); ?></span>
                                    <span style="font-size: 0.875rem; font-weight: 900; color: var(--maroon);"><?php echo htmlspecialchars($val); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; justify-content: center; gap: 1rem;">
                        <form method="POST" action="requests.php">
                            <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                            <button type="submit" name="action" value="approve" class="form-submit" style="margin: 0; background: #16a34a; box-shadow: none;">APPROVE MODIFICATION</button>
                        </form>
                        <form method="POST" action="requests.php">
                            <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                            <button type="submit" name="action" value="reject" class="form-submit" style="margin: 0; background: transparent; border: 2px solid #ef4444; color: #ef4444; box-shadow: none;">REJECT</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
