<?php include '../../includes/sidebar.php'; ?>

<main class="dashboard-container" style="animation: scale-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;">
    <div style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.25rem; font-weight: 900; margin: 0 0 0.5rem 0;">Enrollment</h1>
        <p style="color: var(--text-slate-600); font-weight: 500; margin: 0;">Select from your required curriculum subjects to complete</p>
    </div>

    <!-- Steps Indicator -->
    <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 3rem; overflow-x: auto;">
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--maroon); color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 900;">1</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--border-slate);"></div>
            <span style="font-weight: 700; color: var(--text-slate-600);">Select Subjects</span>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--bg-slate); border: 2px solid var(--border-slate); color: var(--text-slate-400); display: flex; justify-content: center; align-items: center; font-weight: 900;">2</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--border-slate);"></div>
            <span style="font-weight: 700; color: var(--text-slate-400);">Review</span>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--bg-slate); border: 2px solid var(--border-slate); color: var(--text-slate-400); display: flex; justify-content: center; align-items: center; font-weight: 900;">3</div>
            <div style="width: 2rem; height: 0.25rem; background: var(--border-slate);"></div>
            <span style="font-weight: 700; color: var(--text-slate-400);">Payment</span>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--bg-slate); border: 2px solid var(--border-slate); color: var(--text-slate-400); display: flex; justify-content: center; align-items: center; font-weight: 900;">4</div>
            <span style="font-weight: 700; color: var(--text-slate-400);">Confirmation</span>
        </div>
    </div>

    <!-- Main Grid -->
    <form method="POST" action="review.php" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        
        <!-- Subjects List -->
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php
            $subjects = [
                ['id'=>1, 'code'=>'CS 121', 'name'=>'Computer Programming 2', 'units'=>3, 'capacity'=>40, 'enrolled'=>12, 'instructor'=>'Dr. A. Turing', 'schedule'=>'MWF 10:00-11:30', 'type'=>'MAJOR'],
                ['id'=>2, 'code'=>'IT 121', 'name'=>'Fundamentals of Networking', 'units'=>3, 'capacity'=>40, 'enrolled'=>28, 'instructor'=>'Prof. C. Babbage', 'schedule'=>'TTh 14:00-15:30', 'type'=>'MAJOR'],
                ['id'=>3, 'code'=>'MATH 121', 'name'=>'Discrete Mathematics', 'units'=>3, 'capacity'=>35, 'enrolled'=>15, 'instructor'=>'Dr. K. Gödel', 'schedule'=>'MWF 13:00-14:30', 'type'=>'REQUIRED'],
                ['id'=>4, 'code'=>'GE 2', 'name'=>'Readings in Phil. History', 'units'=>3, 'capacity'=>45, 'enrolled'=>40, 'instructor'=>'Prof. J. Rizal', 'schedule'=>'TTh 10:00-11:30', 'type'=>'REQUIRED'],
                ['id'=>5, 'code'=>'PE 2', 'name'=>'Rhythmic Activities', 'units'=>2, 'capacity'=>50, 'enrolled'=>35, 'instructor'=>'Coach G. Santos', 'schedule'=>'WED 09:00-11:00', 'type'=>'REQUIRED'],
            ];

            foreach ($subjects as $idx => $sub):
                $percent = ($sub['enrolled'] / $sub['capacity']) * 100;
            ?>
            <div class="dash-card delay-<?php echo ($idx%5)+1; ?>" style="border-left: 4px solid var(--maroon);">
                <div style="display: flex; gap: 1rem; align-items: flex-start;">
                    <input type="checkbox" name="subjects[]" value="<?php echo htmlspecialchars(json_encode(['code'=>$sub['code'], 'name'=>$sub['name'], 'units'=>$sub['units'], 'type'=>$sub['type']])); ?>" class="subject-checkbox" data-id="<?php echo $sub['id']; ?>" data-units="<?php echo $sub['units']; ?>" data-code="<?php echo $sub['code']; ?>" data-name="<?php echo $sub['name']; ?>" style="width: 1.25rem; height: 1.25rem; accent-color: var(--maroon); margin-top: 0.25rem;">
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <p style="font-size: 0.75rem; font-weight: 900; color: var(--maroon); margin:0;"><?php echo $sub['code']; ?></p>
                                    <?php if($sub['type'] == 'MAJOR'): ?>
                                    <span style="font-size: 0.55rem; background: #fee2e2; color: #b91c1c; padding: 0.15rem 0.4rem; border-radius: 4px; font-weight: 900; letter-spacing: 0.5px;">MAJOR</span>
                                    <?php else: ?>
                                    <span style="font-size: 0.55rem; background: #e0e7ff; color: #4338ca; padding: 0.15rem 0.4rem; border-radius: 4px; font-weight: 900; letter-spacing: 0.5px;">REQUIRED</span>
                                    <?php endif; ?>
                                </div>
                                <h3 style="font-size: 1.125rem; font-weight: 900; margin: 0.25rem 0 0 0;"><?php echo $sub['name']; ?></h3>
                            </div>
                            <span class="badge-outline"><?php echo $sub['units']; ?> units</span>
                        </div>
                        <div class="form-grid-3" style="margin-top: 1rem;">
                            <div>
                                <p style="font-size: 0.6875rem; font-weight: 700; color: var(--text-slate-500); text-transform: uppercase; margin:0;">Instructor</p>
                                <p style="font-size: 0.875rem; font-weight: 900; margin: 0.25rem 0 0 0;"><?php echo $sub['instructor']; ?></p>
                            </div>
                            <div>
                                <p style="font-size: 0.6875rem; font-weight: 700; color: var(--text-slate-500); text-transform: uppercase; margin:0;">Schedule</p>
                                <p style="font-size: 0.875rem; font-weight: 900; margin: 0.25rem 0 0 0;"><?php echo $sub['schedule']; ?></p>
                            </div>
                            <div>
                                <p style="font-size: 0.6875rem; font-weight: 700; color: var(--text-slate-500); text-transform: uppercase; margin:0;">Availability</p>
                                <p style="font-size: 0.875rem; font-weight: 900; margin: 0.25rem 0 0 0;"><?php echo $sub['enrolled'].'/'.$sub['capacity']; ?> enrolled</p>
                            </div>
                        </div>
                        <div style="margin-top: 1rem; background: var(--border-slate); border-radius: 9999px; height: 0.5rem; overflow: hidden;">
                            <div style="background: var(--maroon); height: 100%; width: <?php echo $percent; ?>%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Summary -->
        <div style="position: sticky; top: 6rem; height: max-content;">
            <div class="dash-card">
                <h2 style="font-size: 1.5rem; font-weight: 900; margin: 0 0 1.5rem 0;">Summary</h2>
                <div style="display: flex; flex-direction: column; gap: 0.75rem; border-bottom: 1px solid var(--border-slate); padding-bottom: 1rem; margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-slate-600); font-weight: 500;">Selected Subjects:</span>
                        <span style="font-weight: 900;" id="sum-count">0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-slate-600); font-weight: 500;">Total Units:</span>
                        <span style="font-weight: 900;" id="sum-units">0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-slate-600); font-weight: 500;">Unit Price:</span>
                        <span style="font-weight: 900;">₱2,500</span>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; background: var(--bg-slate); padding: 1rem; border-radius: 0.75rem; margin-bottom: 1.5rem;">
                    <span style="font-size: 1.125rem; font-weight: 900;">Total:</span>
                    <span style="font-size: 1.5rem; font-weight: 900; color: var(--maroon);" id="sum-total">₱0</span>
                </div>

                <div id="btn-proceed-wrapper" style="display: none;">
                    <button type="submit" class="form-submit" style="margin: 0 0 0.5rem 0;" id="btn-review">REVIEW SELECTION</button>
                    <button type="button" class="form-submit" style="margin:0; background: var(--border-slate); color: var(--text-slate-900);" id="btn-clear">CLEAR SELECTION</button>
                </div>

                <div style="margin-top: 2rem; padding: 1rem; background: #f1f5f9; border-radius: 0.75rem; border-left: 4px solid var(--maroon);">
                    <p style="font-size: 0.875rem; font-weight: 500; margin:0; color: var(--text-slate-700);">
                        <strong style="color: var(--maroon);">Note:</strong> Enrollment closes on Dec 15, 2024. Ensure all payments are completed before the deadline.
                    </p>
                </div>
            </div>
            </div>
        </div>
</form>
</main>

<script>
    const checkboxes = document.querySelectorAll('.subject-checkbox');
    const updateSummary = () => {
        let count = 0;
        let units = 0;
        checkboxes.forEach(cb => {
            if (cb.checked) {
                count++;
                units += parseInt(cb.getAttribute('data-units'));
            }
        });
        const total = units * 2500;
        
        document.getElementById('sum-count').innerText = count;
        document.getElementById('sum-units').innerText = units;
        document.getElementById('sum-total').innerText = '₱' + total.toLocaleString();

        document.getElementById('btn-proceed-wrapper').style.display = count > 0 ? 'block' : 'none';
    };

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateSummary);
    });

    document.getElementById('btn-clear').addEventListener('click', () => {
        checkboxes.forEach(cb => cb.checked = false);
        updateSummary();
    });
</script>

</div> <!-- Close dashboard wrapper from sidebar -->
</body>
</html>
