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

    if ($action === 'post_announcement') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $type = $_POST['type'] ?? 'info';
        $author = $_SESSION['first_name'] . ' ' . $_SESSION['last_name'];

        if (empty($title) || empty($content)) {
            $error = "Subject and Content cannot be empty.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO announcements (title, content, author, type) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$title, $content, $author, $type])) {
                $success = "Announcement broadcasted successfully.";
            } else {
                $error = "Failed to post announcement.";
            }
        }
    } elseif ($action === 'delete_announcement') {
        $del_id = $_POST['announcement_id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
        if ($stmt->execute([$del_id])) {
            $success = "Announcement deleted forever.";
        }
    }
}

// Fetch all announcements
$stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
$announcements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin Board | Spartan Portal Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/spartan_portal_php/css/style.css">
    <style>
        body { padding-top: 6rem; background-color: var(--bg-slate); }
        .navbar { background-color: var(--white) !important; border-bottom: 1px solid var(--border-slate); }
    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="dashboard-container" style="max-width: 1000px; margin: 0 auto; animation: scale-in 0.4s forwards;">
    <div style="margin-bottom: 3rem; display: flex; align-items: center; gap: 1rem;">
        <a href="/spartan_portal_php/admin/index.php" style="background: var(--white); padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; color: var(--text-slate-600); font-weight: 900; border: 1px solid var(--border-slate);">← Back</a>
        <div>
            <h1 style="font-size: 2rem; font-weight: 900; margin: 0 0 0.25rem 0;">Centralized Bulletin Board</h1>
            <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Broadcast university-wide announcements to all students and faculty.</p>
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

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        
        <!-- Post New Announcement -->
        <div>
            <div class="dash-card" style="position: sticky; top: 6rem;">
                <h2 style="font-size: 1.25rem; font-weight: 900; margin: 0 0 1rem 0;">Draft Notice</h2>
                
                <form method="POST" action="announcements.php">
                    <input type="hidden" name="action" value="post_announcement">
                    
                    <div class="form-group">
                        <label class="form-label">Classification / Type</label>
                        <select name="type" class="form-select" required>
                            <option value="info">General Information</option>
                            <option value="warning">Important Alert / Deadline</option>
                            <option value="emergency">Emergency / Suspension</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Subject Title</label>
                        <input type="text" name="title" class="form-input" required placeholder="e.g. Enrollment Deadline Extended">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Message Content</label>
                        <textarea name="content" class="form-input" rows="6" required placeholder="Explain the notice in detail..." style="resize: vertical;"></textarea>
                    </div>

                    <button type="submit" class="form-submit" style="margin-top: 1rem;">BROADCAST TO EVERYONE</button>
                </form>
            </div>
        </div>

        <!-- History -->
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Broadcast History</h2>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php if (count($announcements) === 0): ?>
                    <p style="text-align: center; color: var(--text-slate-500); padding: 2rem;">No announcements broadcasted yet.</p>
                <?php else: ?>
                    <?php foreach ($announcements as $ann): 
                        $badge_bg = '#dbeafe'; $badge_color = '#1d4ed8'; $badge_txt = 'Information';
                        if($ann['type'] === 'warning') { $badge_bg = '#fef08a'; $badge_color = '#a16207'; $badge_txt = 'Alert'; }
                        if($ann['type'] === 'emergency') { $badge_bg = '#fee2e2'; $badge_color = '#dc2626'; $badge_txt = 'Emergency'; }
                    ?>
                    <div class="dash-card" style="padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                            <div>
                                <span style="display: inline-block; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; font-weight: 900; background: <?php echo $badge_bg; ?>; color: <?php echo $badge_color; ?>; margin-bottom: 0.5rem; text-transform: uppercase;">
                                    <?php echo $badge_txt; ?>
                                </span>
                                <h3 style="font-size: 1.25rem; font-weight: 900; margin: 0 0 0.25rem 0;"><?php echo htmlspecialchars($ann['title']); ?></h3>
                                <p style="font-size: 0.75rem; color: var(--text-slate-500); margin: 0;">By <?php echo htmlspecialchars($ann['author']); ?> • <?php echo date('M d, Y', strtotime($ann['created_at'])); ?></p>
                            </div>
                            <form method="POST" action="announcements.php" onsubmit="return confirm('Delete this global announcement forever?');">
                                <input type="hidden" name="action" value="delete_announcement">
                                <input type="hidden" name="announcement_id" value="<?php echo $ann['id']; ?>">
                                <button type="submit" style="background: none; border: none; cursor: pointer; color: #ef4444; padding: 0.5rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                </button>
                            </form>
                        </div>
                        <p style="font-size: 0.875rem; line-height: 1.5; color: var(--text-slate-600); margin: 0; white-space: pre-wrap;"><?php echo htmlspecialchars($ann['content']); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>
</main>
</body>
</html>
