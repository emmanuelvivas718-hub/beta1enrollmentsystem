<?php 
require_once '../../includes/db.php';
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

$fullname = strtoupper($user_data['first_name'] . ' ' . $user_data['last_name']);
$qr_payload = "SPARTAN-MAYA-ID-" . $user_data['sr_code'];
// Generate a fake 16 digit maya debit card based on SR code
$card_suffix = substr(preg_replace('/[^0-9]/', '', hash('sha256', $user_data['sr_code'])), 0, 12);
$fake_card_num = "4321 " . substr($card_suffix, 0, 4) . " " . substr($card_suffix, 4, 4) . " " . substr($card_suffix, 8, 4);
?>

<?php include '../../includes/sidebar.php'; ?>

<!-- Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<style>
    /* BSU System Theme Landscape ATM Card */
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap');
    
    .pvc-card {
        width: 440px;
        height: 275px; 
        border-radius: 14px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        overflow: hidden;
        position: relative;
        font-family: 'Outfit', sans-serif;
        box-sizing: border-box;
    }

    /* Red Spartan Maroon Gradient Foundation */
    .pvc-front {
        background: linear-gradient(135deg, var(--maroon), #4a0000);
        color: white;
    }
    
    .pvc-front::after {
        content: '';
        position: absolute;
        bottom: -50px; right: -50px;
        width: 200px; height: 200px;
        background: radial-gradient(circle, rgba(250,197,21,0.2) 0%, transparent 70%); /* Gold accent glow */
        z-index: 1;
    }

    /* Clean Back for ATM standard */
    .pvc-back {
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        color: #1e293b;
        border: 1px solid #cbd5e1;
    }

    /* Magnetic Stripe (Landscape Standard) */
    .mag-stripe {
        width: 100%;
        height: 44px;
        background: #0f172a;
        margin-top: 24px;
    }

    .signature-panel {
        background: repeating-linear-gradient(45deg, #fff, #fff 10px, #e2e8f0 10px, #e2e8f0 20px);
        height: 38px;
        margin: 15px 20px 0 20px;
        position: relative;
        border: 1px solid #94a3b8;
    }
    .signature-panel::after {
        content: 'AUTHORIZED SIGNATURE NOT VALID UNLESS SIGNED';
        position: absolute;
        bottom: -12px; right: 0;
        font-size: 0.45rem; color: #64748b; letter-spacing: 0.5px; font-weight: 700;
    }

    /* Print Specific Overrides */
    @media print {
        @page { margin: 0; }
        body { background: white !important; }
        .sidebar, .topbar, .dash-header-section { display: none !important; }
        .main-content { margin: 0 !important; padding: 20px !important; }
        .dashboard-container { animation: none !important; margin: 0 !important; padding: 0 !important; }
        .pvc-container {
            display: flex; flex-direction: column !important; gap: 30px !important; align-items: flex-start !important;
        }
        .pvc-card { box-shadow: none !important; border: 1px solid #000; }
        .print-page-wrapper {
            position: absolute; left: 0; top: 0; width: 100vw; height: 100vh;
            background: white; z-index: 9999; padding: 2cm;
        }
    }
</style>

<main class="dashboard-container" style="animation: scale-in 0.4s forwards;">
    
    <!-- Action Header -->
    <div class="dash-header-section" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Maya Visa Smart ID</h1>
            <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Co-branded BatStateU Identification and Maya Debit Card.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button onclick="downloadID()" class="form-submit" style="margin: 0; background: var(--border-slate); color: var(--text-slate-900);">SAVE AS IMAGE</button>
            <button onclick="window.print()" class="form-submit" style="margin: 0;">PRINT PVC ID</button>
        </div>
    </div>

    <!-- The ID Cards wrapper that will be printed -->
    <div class="print-page-wrapper">
        <div class="pvc-container" id="id-capture-zone" style="display: flex; justify-content: center; gap: 3rem; flex-wrap: wrap; margin-top: 3rem;">
            
            <!-- FRONT ID: LANDSCAPE BSU THEME -->
            <div class="pvc-card pvc-front" id="front-id">
                
                <!-- BSU Official Header -->
                <div style="position: absolute; top: 1.25rem; left: 1.5rem; right: 1.5rem; display: flex; justify-content: space-between; align-items: flex-start; z-index: 10;">
                    <!-- Official BatStateU Logo (Local Asset) -->
                    <img src="/spartan_portal_php/assets/images/Batangas_State_Logo.png" alt="BSU" crossorigin="anonymous" style="height: 48px;">
                    <div style="text-align: right; line-height: 1.1; margin-top: 6px;">
                        <div style="font-weight: 900; font-size: 0.9rem; color: var(--gold); letter-spacing: 1px;">BATANGAS STATE UNIVERSITY</div>
                        <div style="font-weight: 700; font-size: 0.55rem; color: #fca5a5; letter-spacing: 0.5px;">The National Engineering University</div>
                    </div>
                </div>

                <!-- EMV Smart Chip & Contactless (Landscape Placement) -->
                <div style="position: absolute; left: 2.5rem; top: 5.5rem; z-index: 15; display: flex; align-items: center; gap: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="34" viewBox="0 0 40 30">
                        <rect width="40" height="30" rx="4" fill="#fcd34d" stroke="#d97706" stroke-width="1.5"/>
                        <path d="M 0 10 L 12 10 M 0 20 L 12 20 M 40 10 L 28 10 M 40 20 L 28 20 M 12 0 L 12 30 M 28 0 L 28 30 M 16 0 L 16 30 M 24 0 L 24 30" stroke="#d97706" stroke-width="1.5" fill="none"/>
                        <rect x="16" y="8" width="8" height="14" rx="2" stroke="#d97706" fill="none" stroke-width="1.5"/>
                    </svg>
                    <!-- Contactless Icon Perfectly Aligned -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.9;"><path d="M8.5 14c-.3-.8-.3-1.6 0-2.4"/><path d="M12 16.5c-.8-1.5-.8-3 0-4.5"/><path d="M15.5 19c-1.3-2.2-1.3-4.5 0-6.7"/><path d="M19 21.5c-1.8-3-1.8-6 0-9"/></svg>
                </div>

                <!-- Portrait -->
                <div style="position: absolute; top: 5rem; right: 1.5rem; width: 90px; height: 90px; background: white; border-radius: 8px; border: 3px solid var(--gold); display: flex; align-items: center; justify-content: center; font-size: 3rem; z-index: 10; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                    🧑‍🎓
                </div>

                <!-- Details -->
                <div style="position: absolute; bottom: 2rem; left: 1.5rem; z-index: 10;">
                    <div style="font-size: 0.65rem; color: var(--gold); font-weight: 700; letter-spacing: 1.5px; margin-bottom: 4px;">STUDENT IDENTIFICATION</div>
                    <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 0.5rem 0; line-height: 1;"><?php echo htmlspecialchars($fullname); ?></h2>
                    <p style="font-size: 0.85rem; color: #fca5a5; font-weight: 500; margin: 0 0 0.25rem 0;"><?php echo htmlspecialchars($user_data['campus']); ?> Campus</p>
                    <p style="font-size: 1rem; color: white; font-weight: 900; margin: 0; letter-spacing: 2px;"><?php echo htmlspecialchars($user_data['sr_code']); ?></p>
                </div>

                <!-- White Visa Logo -->
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="18" viewBox="0 0 256 83" fill="none" style="position: absolute; bottom: 1.5rem; right: 1.5rem; z-index: 10; opacity: 0.9;">
                    <path d="M109.919 0.825195L72.4839 82.2612H44.6219L27.027 19.3496C25.3768 15.3524 23.9573 13.5658 20.2662 11.5369L0 0.825195H2.43323C13.2088 0.825195 22.022 7.02456 24.5804 17.514L41.3447 82.2612H70.3698L109.919 0.825195Z" fill="#fff"/>
                    <path d="M141.488 0.825195H115.111V82.2612H141.488V0.825195Z" fill="#fff"/>
                    <path d="M228.093 0.825195C216.58 0.825195 204.664 6.30232 201.21 21.056L196.38 43.1517C194.214 55.4851 204.148 57.0674 213.396 59.8517C224.227 63.136 226.786 65.6811 226.786 71.0189C226.786 80.0094 214.398 83.3323 203.22 80.048L193.305 76.5165L190.165 92.2036C201.767 96.0955 214.398 96.8856 226.29 93.9431C240.233 90.5404 253.947 83.1979 255.518 64.9272C256.772 50.1444 246.335 44.4172 233.154 40.5487C224.686 38.0772 222.052 35.5367 222.122 30.6865C222.192 22.6105 231.989 19.3879 241.134 22.2576L249.771 25.1764L252.825 8.94821C244.382 6.00578 235.486 1.48292 228.093 0.825195Z" fill="#fff"/>
                    <path d="M198.672 58.7497C197.873 59.1394 196.2 59.7214 195.148 60.1039L184.288 82.2612H156.402C157.098 79.4312 165.719 36.1953 165.719 36.1953C165.719 36.1953 167.3 27.6047 172.197 19.2323C174.659 15.0232 178.694 11.2339 184.157 8.24357C190.316 4.87754 196.2 3.19835 198.672 2.6V0.825195C198.672 0.825195 186.292 0.94523 177.302 4.41913C163.784 9.62067 151.042 28.5284 148.98 39.51C147.284 48.5147 142.138 72.8446 142.138 72.8446L135.093 37.3787C133.275 27.3201 126.333 13.9168 116.892 7.73427C115.86 7.05051 113.881 6.1368 112.571 5.56453L123.639 58.7497H198.672Z" fill="#fff"/>
                </svg>
            </div>

            <!-- BACK ID: DEBIT DETAILS & SCAN -->
            <div class="pvc-card pvc-back" id="back-id">
                
                <div class="mag-stripe"></div>

                <div class="signature-panel"></div>

                <div style="padding: 1.5rem 1.5rem 0 1.5rem; flex-grow: 1; display: flex; flex-direction: column;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: auto;">
                        <!-- Maya Debit Details -->
                        <div>
                            <div style="font-family: monospace; font-size: 1.25rem; letter-spacing: 2px; color: #334155; font-weight: 700; margin-bottom: 0.5rem;">
                                <?php echo $fake_card_num; ?>
                            </div>
                            <div style="display: flex; gap: 1.5rem; color: #64748b; font-size: 0.65rem; font-family: monospace;">
                                <div>
                                    <span>VALID THRU</span>
                                    <span style="color: #1e293b; margin-left: 0.25rem; font-size: 0.85rem; font-weight: 700;">10/29</span>
                                </div>
                                <div>
                                    <span>CVV</span>
                                    <span style="color: white; margin-left: 0.25rem; font-size: 0.85rem; background: #64748b; padding: 2px 6px; border-radius: 2px;">824</span>
                                </div>
                            </div>
                        </div>

                        <!-- Scan clearance -->
                        <div style="display: flex; flex-direction: column; align-items: flex-end;">
                            <div id="qrcode-back" style="padding: 0.3rem; background: white; border: 1px solid #cbd5e1; border-radius: 4px;"></div>
                            <p style="font-size: 0.5rem; color: #64748b; font-weight: 700; margin: 4px 0 0 0; text-transform: uppercase;">Scan For Security</p>
                        </div>
                    </div>

                    <!-- Fine Print & Logos -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1rem;">
                        <div style="font-size: 0.5rem; color: #64748b; line-height: 1.3; text-align: justify; max-width: 65%;">
                            This card is the property of Maya Bank, Inc. and must be returned upon request. Issued under license by Visa. Use of this card is subject to Maya Terms and Conditions. For customer service, visit maya.ph or call (+632) 8845-7788. Found cards must be surrendered to Batangas State University.
                        </div>
                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 1rem;">
                            <!-- Official Maya Vector Logo -->
                            <img src="/spartan_portal_php/assets/images/Maya_logo.png" crossorigin="anonymous" alt="Maya" style="height: 14px;">
                            <!-- Official BancNet Vector Logo -->
                            <img src="/spartan_portal_php/assets/images/BancNet_logo.png" crossorigin="anonymous" alt="BancNet" style="height: 18px;">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
    // Gen QR Code
    new QRCode(document.getElementById("qrcode-back"), {
        text: "<?php echo $qr_payload; ?>",
        width: 64,
        height: 64,
        colorDark : "#0f172a",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.M
    });

    // Save Image
    function downloadID() {
        const idZone = document.getElementById("id-capture-zone");
        html2canvas(idZone, {
            scale: 3, 
            useCORS: true,
            backgroundColor: null
        }).then(canvas => {
            let link = document.createElement('a');
            link.download = "BatStateU_Maya_ID.png";
            link.href = canvas.toDataURL("image/png");
            link.click();
        });
    }
</script>

</div>
</body>
</html>
