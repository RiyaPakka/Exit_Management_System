<?php
$page_title = 'Submit Resignation';
$user_role = 'employee';
$user_name = isset($employee_name) ? $employee_name : 'Employee';
$this->load->view('templates/header');
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="ems-card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 10px; color: #333;">
                <i class="fas fa-file-signature"></i> Submit Resignation
            </h3>
            <p style="color: #666; margin-bottom: 30px;">
                Please fill in the details below to submit your resignation
            </p>

            <form action="" method="POST" id="resignationForm">
                
<!-- Employee Details (Auto-filled) -->
<div class="card" style="background: #f8f9fa; border: none; padding: 20px; margin-bottom: 25px; border-radius: 12px;">
    <h6 style="font-weight: 700; margin-bottom: 15px;">
        <i class="fas fa-user"></i> Member Details
    </h6>
    <div class="row">
        <div class="col-md-6">
            <p style="margin: 5px 0;">
                <strong>Name:</strong> <?= isset($employee['name']) ? htmlspecialchars($employee['name']) : 'N/A'; ?>
            </p>

            <p style="margin: 5px 0;">
                <strong>Member ID:</strong> <?= isset($employee['emp_code']) ? htmlspecialchars($employee['emp_code']) : 'N/A'; ?>
            </p>
        </div>

        <div class="col-md-6">
            <p style="margin: 5px 0;">
                <strong>Designation:</strong> <?= isset($employee['designation']) ? htmlspecialchars($employee['designation']) : 'N/A'; ?>
            </p>

            <p style="margin: 5px 0;">
                <strong>Sangh:</strong> <?= isset($employee['sangh_name']) ? htmlspecialchars($employee['sangh_name']) : 'N/A'; ?>
            </p>
        </div>
    </div>
</div>


                <!-- Reason for Resignation -->
<div class="form-group">
    <label style="font-weight: 600;">
        <i class="fas fa-question-circle"></i> Reason for Leaving <span class="text-danger">*</span>
    </label>

    <select name="reason" id="reasonSelect" class="form-control" required style="border-radius: 10px; padding: 12px;">
        <option value="">Select Reason</option>
        <option value="better_opportunity">Better Opportunity</option>
        <option value="higher_studies">Higher Studies</option>
        <option value="personal_reasons">Personal Reasons</option>
        <option value="relocation">Relocation</option>
        <option value="health_issues">Health Issues</option>
        <option value="career_change">Career Change</option>
        <option value="other">Other</option>
    </select>
</div>

<!-- Other Reason Input (Hidden by default) -->
<div class="form-group" id="otherReasonDiv" style="display: none;">
    <label style="font-weight: 600;">
        Please specify your reason <span class="text-danger">*</span>
    </label>
    <input type="text" name="other_reason" id="otherReasonInput" 
           class="form-control" 
           placeholder="Enter your reason"
           style="border-radius: 10px; padding: 12px;">
</div>

                <!-- Notice Period -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-clock"></i> Notice Period <span class="text-danger">*</span>
                    </label>
                    <select name="notice_period" id="noticePeriod" class="form-control" required style="border-radius: 10px; padding: 12px;">
                        <option value="">Select Notice Period</option>
                        <option value="30">30 Days</option>
                        <option value="45">45 Days</option>
                        <option value="60">60 Days</option>
                        <option value="90">90 Days</option>
                    </select>
                    <small class="text-muted">As per your employment contract</small>
                </div>

                <!-- Last Working Day -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-calendar"></i> Proposed Last Working Day <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="last_working_day" id="lastWorkingDay" class="form-control" required min="<?= date('Y-m-d', strtotime('+30 days')); ?>" style="border-radius: 10px; padding: 12px;">
                    <small class="text-muted">Based on notice period selection</small>
                </div>

                <!-- Comments -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-comment"></i> Additional Comments (Optional)
                    </label>
                    <textarea name="comments" class="form-control" rows="4" placeholder="Any additional information you'd like to share..." style="border-radius: 10px; padding: 12px;"></textarea>
                </div>

                <!-- Important Note -->
                <div class="alert" style="background: linear-gradient(135deg, #fff3cd, #ffeaa7); border-left: 5px solid #ffc107; margin: 25px 0;">
                    <h6 style="font-weight: 700; margin-bottom: 10px;">
                        <i class="fas fa-info-circle"></i> Important Information
                    </h6>
                    <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                        <li>Your resignation will be sent to your reporting manager for approval</li>
                        <li>You can revoke your resignation before it's accepted by your manager</li>
                        <li>Once accepted, you'll receive further instructions for exit formalities</li>
                        <li>Notifications will be sent to HR, Business Head, and Payroll teams</li>
                    </ul>
                </div>

                <!-- Terms & Conditions -->
                <div class="form-check" style="margin: 20px 0;">
                    <input type="checkbox" class="form-check-input" id="termsCheck" required>
                    <label class="form-check-label" for="termsCheck" style="font-weight: 500;">
                        I confirm that the information provided is accurate and I understand the resignation process
                    </label>
                </div>

                <!-- Buttons -->
                <div class="text-center" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px; min-width: 200px;">
                        <i class="fas fa-paper-plane"></i> Submit Resignation
                    </button>
                    <a href="<?= base_url('ExitManagement/employee_dashboard'); ?>" class="btn btn-lg" style="background: #6c757d; color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px; min-width: 200px; margin-left: 10px;">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
// Calculate Last Working Day based on Notice Period
document.getElementById('noticePeriod').addEventListener('change', function() {
    const days = parseInt(this.value);
    if (days) {
        const today = new Date();
        const lwd = new Date(today.setDate(today.getDate() + days));
        document.getElementById('lastWorkingDay').valueAsDate = lwd;
    }
});

// Form Validation
document.getElementById('resignationForm').addEventListener('submit', function(e) {
    if (!document.getElementById('termsCheck').checked) {
        e.preventDefault();
        alert('Please accept the terms and conditions');
        return false;
    }
    
    if (confirm('Are you sure you want to submit your resignation? This action will notify your manager and HR team.')) {
        return true;
    } else {
        e.preventDefault();
        return false;
    }
});

// Show/Hide Other Reason Field
document.getElementById('reasonSelect').addEventListener('change', function() {
    const otherDiv = document.getElementById('otherReasonDiv');
    const otherInput = document.getElementById('otherReasonInput');

    if (this.value === 'other') {
        otherDiv.style.display = 'block';
        otherInput.setAttribute('required', 'required');
    } else {
        otherDiv.style.display = 'none';
        otherInput.removeAttribute('required');
        otherInput.value = '';
    }
});

</script>

<?php $this->load->view('templates/footer'); ?>