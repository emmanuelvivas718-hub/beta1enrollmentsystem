<?php 
require_once '../../includes/db.php';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

$fullname = strtoupper($user_data['last_name'] . ', ' . $user_data['first_name'] . ' ' . $user_data['middle_name']);
?>

<?php include '../../includes/sidebar.php'; ?>

<style>
    /* Classic SIS Tabular Styles */
    .sis-table { width: 100%; border-collapse: collapse; font-family: 'Inter', sans-serif; font-size: 0.8rem; margin-bottom: 2rem; background: var(--white); box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .sis-table th { background: #800000; color: white; padding: 0.5rem; text-align: left; font-weight: 700; border: 1px solid #600000; }
    .sis-table td { padding: 0.5rem; border: 1px solid var(--border-slate); color: #333; }
    .sis-table tr:nth-child(even) { background-color: #f8fafc; }
    .sis-table tr:hover { background-color: #f1f5f9; }
    
    .sis-header-table { width: 100%; margin-bottom: 1.5rem; border-collapse: collapse; }
    .sis-header-table td { padding: 0.25rem 0.5rem; font-size: 0.85rem; }
    .sis-header-label { font-weight: 900; color: #555; width: 120px; }
    .sis-header-value { font-weight: 700; color: #000; border-bottom: 1px solid #ccc; }

    .sis-title-bar { background: #e2e8f0; border-left: 5px solid #800000; padding: 0.5rem 1rem; font-weight: 900; color: #1e293b; margin-bottom: 1rem; text-transform: uppercase; font-size: 0.9rem; }
</style>

<main class="dashboard-container" style="animation: scale-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0; color: #800000;">Student Information</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Batangas State University Classic Portal View</p>
    </div>

    <!-- Student Profile Header (Classic) -->
    <div class="dash-card" style="padding: 1.5rem;">
        <table class="sis-header-table">
            <tr>
                <td class="sis-header-label">Student No:</td>
                <td class="sis-header-value"><?php echo htmlspecialchars($user_data['sr_code']); ?></td>
                <td class="sis-header-label">Semester:</td>
                <td class="sis-header-value">1st Semester, AY 2024-2025</td>
            </tr>
            <tr>
                <td class="sis-header-label">Student Name:</td>
                <td class="sis-header-value" colspan="3"><?php echo htmlspecialchars($fullname); ?></td>
            </tr>
            <tr>
                <td class="sis-header-label">Program:</td>
                <td class="sis-header-value">Bachelor of Science in Computer Science</td>
                <td class="sis-header-label">Year Level:</td>
                <td class="sis-header-value">First Year</td>
            </tr>
            <tr>
                <td class="sis-header-label">Campus:</td>
                <td class="sis-header-value"><?php echo htmlspecialchars($user_data['campus']); ?></td>
                <td class="sis-header-label">Status:</td>
                <td class="sis-header-value" style="color: #16a34a;">ENROLLED</td>
            </tr>
        </table>
    </div>

    <!-- Tabs Menu -->
    <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem; border-bottom: 2px solid var(--border-slate);">
        <button class="tab-btn active" data-target="sis-schedule" style="background: var(--white); border: 2px solid var(--border-slate); border-bottom: none; border-radius: 0.5rem 0.5rem 0 0; padding: 0.5rem 1rem; font-weight: 900; font-size: 0.8rem; cursor: pointer; color: #800000;">Registration Form</button>
        <button class="tab-btn" data-target="sis-curriculum" style="background: #f8fafc; border: 2px solid var(--border-slate); border-bottom: none; border-radius: 0.5rem 0.5rem 0 0; padding: 0.5rem 1rem; font-weight: 900; font-size: 0.8rem; cursor: pointer; color: #64748b;">Curriculum Evaluation</button>
    </div>

    <!-- CLASS SCHEDULE TAB -->
    <div id="sis-schedule" class="tab-pane" style="display: block;">
        <div class="sis-title-bar">Officially Enrolled Subjects (Schedule of Classes)</div>
        <table class="sis-table">
            <thead>
                <tr>
                    <th>Section</th>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Units</th>
                    <th>Days</th>
                    <th>Time</th>
                    <th>Room</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>CS101-A</td>
                    <td>CS 101</td>
                    <td>Introduction to Computing</td>
                    <td style="text-align: center;">3.0</td>
                    <td>M / W</td>
                    <td>08:00 AM - 09:30 AM</td>
                    <td>LAB 1</td>
                </tr>
                <tr>
                    <td>CS102-A</td>
                    <td>CS 102</td>
                    <td>Computer Programming 1</td>
                    <td style="text-align: center;">3.0</td>
                    <td>T / TH</td>
                    <td>10:00 AM - 11:30 AM</td>
                    <td>LAB 2</td>
                </tr>
                <tr>
                    <td>GE101-A</td>
                    <td>GE 101</td>
                    <td>Understanding the Self</td>
                    <td style="text-align: center;">3.0</td>
                    <td>F</td>
                    <td>01:00 PM - 04:00 PM</td>
                    <td>RM 101</td>
                </tr>
                <tr>
                    <td>MATH101-A</td>
                    <td>MATH 101</td>
                    <td>College Algebra</td>
                    <td style="text-align: center;">3.0</td>
                    <td>M / W</td>
                    <td>10:00 AM - 11:30 AM</td>
                    <td>RM 105</td>
                </tr>
                <tr>
                    <td>PE101-A</td>
                    <td>PE 101</td>
                    <td>Physical Fitness and Health</td>
                    <td style="text-align: center;">2.0</td>
                    <td>T</td>
                    <td>01:00 PM - 03:00 PM</td>
                    <td>GYM</td>
                </tr>
                <tr style="font-weight: 900; background: #e2e8f0;">
                    <td colspan="3" style="text-align: right;">TOTAL UNITS:</td>
                    <td style="text-align: center;">14.0</td>
                    <td colspan="3"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- CURRICULUM TAB -->
    <div id="sis-curriculum" class="tab-pane" style="display: none;">
        <div class="sis-title-bar">Curriculum Registration Checklist - First Year, 1st Semester</div>
        <table class="sis-table">
            <thead>
                <tr>
                    <th>Subject Code</th>
                    <th>Subject Description</th>
                    <th>Prerequisite</th>
                    <th>Units</th>
                    <th>Grade</th>
                    <th>Completion</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: 700;">CS 101</td>
                    <td>Introduction to Computing</td>
                    <td>None</td>
                    <td style="text-align: center;">3.0</td>
                    <td style="text-align: center;"></td>
                    <td style="color: #16a34a; font-weight: 700;">Current</td>
                </tr>
                <tr>
                    <td style="font-weight: 700;">CS 102</td>
                    <td>Computer Programming 1</td>
                    <td>None</td>
                    <td style="text-align: center;">3.0</td>
                    <td style="text-align: center;"></td>
                    <td style="color: #16a34a; font-weight: 700;">Current</td>
                </tr>
                <tr>
                    <td style="font-weight: 700;">GE 101</td>
                    <td>Understanding the Self</td>
                    <td>None</td>
                    <td style="text-align: center;">3.0</td>
                    <td style="text-align: center;"></td>
                    <td style="color: #16a34a; font-weight: 700;">Current</td>
                </tr>
                <tr>
                    <td style="font-weight: 700;">MATH 101</td>
                    <td>College Algebra</td>
                    <td>None</td>
                    <td style="text-align: center;">3.0</td>
                    <td style="text-align: center;"></td>
                    <td style="color: #16a34a; font-weight: 700;">Current</td>
                </tr>
                <tr>
                    <td style="font-weight: 700;">PE 101</td>
                    <td>Physical Fitness and Health</td>
                    <td>None</td>
                    <td style="text-align: center;">2.0</td>
                    <td style="text-align: center;"></td>
                    <td style="color: #16a34a; font-weight: 700;">Current</td>
                </tr>
                <tr>
                    <td style="font-weight: 700;">NSTP 101</td>
                    <td>Civic Welfare Training Service 1</td>
                    <td>None</td>
                    <td style="text-align: center;">3.0</td>
                    <td style="text-align: center;">1.50</td>
                    <td style="color: #2563eb; font-weight: 700;">Credited</td>
                </tr>
            </tbody>
        </table>

        <div class="sis-title-bar" style="margin-top: 2rem;">First Year, 2nd Semester</div>
        <table class="sis-table">
            <thead>
                <tr>
                    <th>Subject Code</th>
                    <th>Subject Description</th>
                    <th>Prerequisite</th>
                    <th>Units</th>
                    <th>Grade</th>
                    <th>Completion</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: 700;">CS 103</td>
                    <td>Computer Programming 2</td>
                    <td>CS 102</td>
                    <td style="text-align: center;">3.0</td>
                    <td style="text-align: center;"></td>
                    <td style="color: #dc2626; font-weight: 700;">Required</td>
                </tr>
                <tr>
                    <td style="font-weight: 700;">DS 101</td>
                    <td>Discrete Structures 1</td>
                    <td>MATH 101</td>
                    <td style="text-align: center;">3.0</td>
                    <td style="text-align: center;"></td>
                    <td style="color: #dc2626; font-weight: 700;">Required</td>
                </tr>
                <tr>
                    <td style="font-weight: 700;">GE 102</td>
                    <td>Readings in Philippine History</td>
                    <td>None</td>
                    <td style="text-align: center;">3.0</td>
                    <td style="text-align: center;"></td>
                    <td style="color: #dc2626; font-weight: 700;">Required</td>
                </tr>
            </tbody>
        </table>
    </div>
</main>

<script>
    const btns = document.querySelectorAll('.tab-btn');
    const panes = document.querySelectorAll('.tab-pane');

    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => {
                b.style.background = '#f8fafc';
                b.style.color = '#64748b';
            });
            panes.forEach(p => p.style.display = 'none');
            
            btn.style.background = 'var(--white)';
            btn.style.color = '#800000';
            document.getElementById(btn.getAttribute('data-target')).style.display = 'block';
        });
    });
</script>

</div> <!-- Close dashboard wrapper from sidebar -->
</body>
</html>
