<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;">
    <div style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Finance</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Manage your payments and view financial statements</p>
    </div>

    <!-- Summary Cards -->
    <div class="form-grid-3" style="margin-bottom: 3rem;">
        <div class="dash-stat bg-red-100 delay-1" style="border-left: 4px solid var(--maroon);">
            <div style="font-size: 3rem; margin-bottom: 0.75rem;">💵</div>
            <p style="color: var(--text-slate-600); font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0;">Total Amount Due</p>
            <p style="font-size: 2.25rem; font-weight: 900; margin: 0.5rem 0 0 0;">₱45,000</p>
        </div>
        <div class="dash-stat bg-green-100 delay-2" style="border-left: 4px solid #22c55e;">
            <div style="font-size: 3rem; margin-bottom: 0.75rem;">✓</div>
            <p style="color: var(--text-slate-600); font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0;">Amount Paid</p>
            <p style="font-size: 2.25rem; font-weight: 900; margin: 0.5rem 0 0 0;">₱30,000</p>
        </div>
        <div class="dash-stat bg-yellow-100 delay-3" style="border-left: 4px solid #eab308;">
            <div style="font-size: 3rem; margin-bottom: 0.75rem;">⚠️</div>
            <p style="color: var(--text-slate-600); font-size: 0.75rem; font-weight: 900; text-transform: uppercase; margin:0;">Balance Due</p>
            <p style="font-size: 2.25rem; font-weight: 900; margin: 0.5rem 0 0 0;">₱15,000</p>
        </div>
    </div>

    <!-- Progress -->
    <div class="dash-card" style="margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Payment Progress</h2>
        <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
            <span style="color: var(--text-slate-600); font-weight: 500;">Overall Progress</span>
            <span style="font-weight: 900; color: var(--maroon);">67%</span>
        </div>
        <div style="width: 100%; background: var(--border-slate); border-radius: 9999px; height: 0.75rem; overflow: hidden;">
            <div style="background: var(--maroon); height: 100%; width: 67%;"></div>
        </div>
    </div>

    <!-- Tabs Menu -->
    <div style="display: flex; gap: 1rem; border-bottom: 1px solid var(--border-slate); margin-bottom: 2rem; overflow-x: auto;">
        <button class="tab-btn active" data-target="tab-payments" style="background: none; border: none; border-bottom: 2px solid var(--maroon); color: var(--maroon); font-weight: 900; padding: 0.75rem 1.5rem; font-size: 0.875rem; cursor: pointer; text-transform: uppercase;">Payments</button>
        <button class="tab-btn" data-target="tab-fees" style="background: none; border: none; border-bottom: 2px solid transparent; color: var(--text-slate-600); font-weight: 900; padding: 0.75rem 1.5rem; font-size: 0.875rem; cursor: pointer; text-transform: uppercase;">Fees</button>
        <button class="tab-btn" data-target="tab-scholarship" style="background: none; border: none; border-bottom: 2px solid transparent; color: var(--text-slate-600); font-weight: 900; padding: 0.75rem 1.5rem; font-size: 0.875rem; cursor: pointer; text-transform: uppercase;">Scholarship</button>
    </div>

    <!-- Tab Contents -->
    <div id="tab-payments" class="tab-pane dash-card" style="display: block;">
        <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Payment History</h2>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php
            $payments = [
                ['desc'=>'Tuition Payment - 1st Semester', 'date'=>'10/15/2024', 'amount'=>15000, 'status'=>'completed'],
                ['desc'=>'Tuition Payment - Lab Fee', 'date'=>'11/10/2024', 'amount'=>3000, 'status'=>'completed'],
                ['desc'=>'Tuition Payment - Miscellaneous', 'date'=>'11/20/2024', 'amount'=>12000, 'status'=>'completed'],
                ['desc'=>'Pending Payment - 2nd Semester', 'date'=>'12/01/2024', 'amount'=>15000, 'status'=>'pending'],
            ];
            foreach($payments as $p):
            ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border: 1px solid var(--border-slate); border-radius: 0.75rem;">
                <div>
                    <p style="font-size: 0.875rem; font-weight: 900; margin:0;"><?php echo $p['desc']; ?></p>
                    <p style="font-size: 0.75rem; color: var(--text-slate-500); font-weight: 500; margin: 0.5rem 0 0 0;"><?php echo $p['date']; ?></p>
                </div>
                <div style="text-align: right;">
                    <p style="font-size: 0.875rem; font-weight: 900; margin:0;">₱<?php echo number_format($p['amount']); ?></p>
                    <?php if($p['status'] == 'completed'): ?>
                        <span class="badge-outline bg-green-100 text-status-green" style="display:inline-block; margin-top: 0.5rem;">✓ Completed</span>
                    <?php else: ?>
                        <span class="badge-outline bg-yellow-100 text-status-yellow" style="display:inline-block; margin-top: 0.5rem;">⏳ Pending</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button onclick="window.location.href='/spartan_portal_php/dashboard/enrollment/payment.php'" class="form-submit" style="margin-top: 2rem;">MAKE NEW PAYMENT</button>
    </div>

    <div id="tab-fees" class="tab-pane dash-card" style="display: none;">
        <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Fee Structure</h2>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php
            $fees = [
                ['name'=>'Tuition Fee', 'amount'=>30000, 'status'=>'paid'],
                ['name'=>'Laboratory Fee', 'amount'=>3000, 'status'=>'paid'],
                ['name'=>'Miscellaneous Fee', 'amount'=>5000, 'status'=>'paid'],
                ['name'=>'Student Activity Fee', 'amount'=>2000, 'status'=>'paid'],
                ['name'=>'Library Fee', 'amount'=>5000, 'status'=>'pending'],
            ];
            foreach($fees as $f):
            ?>
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border: 1px solid var(--border-slate); border-radius: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 0.75rem; height: 0.75rem; border-radius: 50%; background: <?php echo $f['status']=='paid' ? '#22c55e' : '#eab308'; ?>;"></div>
                    <p style="font-size: 0.875rem; font-weight: 900; margin:0;"><?php echo $f['name']; ?></p>
                </div>
                <div style="text-align: right;">
                    <p style="font-size: 0.875rem; font-weight: 900; margin:0;">₱<?php echo number_format($f['amount']); ?></p>
                    <p style="font-size: 0.75rem; font-weight: 900; margin:0; color: <?php echo $f['status']=='paid' ? '#16a34a' : '#ca8a04'; ?>;"><?php echo $f['status']=='paid' ? '✓ Paid' : '⏳ Pending'; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="tab-scholarship" class="tab-pane dash-card" style="display: none;">
        <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Scholarship Status</h2>
        <div style="padding: 2rem; border: 2px solid var(--maroon); border-radius: 1rem; background: var(--bg-slate); margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
                <div>
                    <p style="font-size: 1.125rem; font-weight: 900; margin:0;">Merit Scholarship</p>
                    <p style="font-size: 0.875rem; color: var(--text-slate-600); font-weight: 500; margin: 0.5rem 0 0 0;">Academic Excellence Award</p>
                </div>
                <span class="badge-outline" style="background: var(--maroon); color: var(--white);">Active</span>
            </div>
            <div class="form-grid-3">
                <div>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); text-transform: uppercase; margin:0;">Award Amount</p>
                    <p style="font-size: 1.125rem; font-weight: 900; margin: 0.25rem 0 0 0;">₱25,000</p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); text-transform: uppercase; margin:0;">Semester</p>
                    <p style="font-size: 1.125rem; font-weight: 900; margin: 0.25rem 0 0 0;">2024-2025</p>
                </div>
                <div>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-slate-500); text-transform: uppercase; margin:0;">Status</p>
                    <p style="font-size: 1.125rem; font-weight: 900; margin: 0.25rem 0 0 0; color: var(--maroon);">✓ Approved</p>
                </div>
            </div>
        </div>
        <button onclick="window.location.href='/spartan_portal_php/dashboard/services/scholarships.php'" class="form-submit" style="background: var(--border-slate); color: var(--text-slate-900); margin:0;">VIEW SCHOLARSHIP DETAILS</button>
    </div>

</main>

<script>
    const btns = document.querySelectorAll('.tab-btn');
    const panes = document.querySelectorAll('.tab-pane');

    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => {
                b.style.borderBottomColor = 'transparent';
                b.style.color = 'var(--text-slate-600)';
            });
            panes.forEach(p => p.style.display = 'none');
            
            btn.style.borderBottomColor = 'var(--maroon)';
            btn.style.color = 'var(--maroon)';
            document.getElementById(btn.getAttribute('data-target')).style.display = 'block';
        });
    });
</script>

</div> <!-- Close dashboard wrapper from sidebar -->
</body>
</html>
