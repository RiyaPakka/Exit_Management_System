<?php
$page_title = 'Farewell Email';
$user_role = isset($user_role) ? $user_role : 'admin';
$user_name = isset($user_name) ? $user_name : 'Admin';
$this->load->view('templates/header');
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="ems-card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 20px; color: #333;">
                <i class="fas fa-hand-peace"></i> Farewell Email Notification
            </h3>

            <div class="alert" style="background: linear-gradient(135deg, #d1ecf1, #bee5eb); border-left: 5px solid #17a2b8; margin-bottom: 25px;">
                <i class="fas fa-info-circle"></i> <strong>Auto-Generated Email:</strong> This farewell email will be automatically sent to all team members upon resignation acceptance.
            </div>

            <div class="card" style="border: none; background: #f8f9fa; padding: 30px; margin-bottom: 25px; border-radius: 12px;">
                <h6 style="font-weight: 700; margin-bottom: 20px;">Email Preview</h6>
                
                <div style="background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #ddd;">
                    <p style="margin-bottom: 15px;"><strong>Subject:</strong> Farewell - <?= isset($employee_name) ? $employee_name : 'Employee Name'; ?></p>
                    
                    <hr style="margin: 20px 0;">
                    
                    <p>Dear Team,</p>
                    
                    <p>We would like to inform you that <strong><?= isset($employee_name) ? $employee_name : 'Employee Name'; ?></strong> from the <strong><?= isset($department) ? $department : 'Department'; ?></strong> will be leaving us on <strong><?= isset($lwd) ? date('d M Y', strtotime($lwd)) : 'Date'; ?></strong>.</p>
                    
                    <p>During their tenure with us, <?= isset($employee_name) ? $employee_name : 'they'; ?> has made significant contributions to our team and we wish them all the best in their future endeavors.</p>
                    
                    <p>Please join us in wishing <?= isset($employee_name) ? $employee_name : 'them'; ?> success in their next chapter.</p>
                    
                    <p style="margin-top: 30px;">
                        Best Regards,<br>
                        <strong>HR Team</strong>
                    </p>
                </div>
            </div>

            <div class="text-center">
                <button type="button" class="btn btn-lg" onclick="sendFarewellEmail()" style="background: linear-gradient(135deg, #28a745, #20c997); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px;">
                    <i class="fas fa-paper-plane"></i> Send Farewell Email
                </button>
                <a href="<?= base_url('ExitManagement/admin_dashboard'); ?>" class="btn btn-lg" style="background: #6c757d; color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px; margin-left: 10px;">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function sendFarewellEmail() {
    if (confirm('Are you sure you want to send the farewell email to all team members?')) {
        // AJAX call to send email
        alert('Farewell email sent successfully!');
        window.location.href = '<?= base_url("ExitManagement/admin_dashboard"); ?>';
    }
}
</script>

<?php $this->load->view('templates/footer'); ?>