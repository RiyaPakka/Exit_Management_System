<?php
$page_title = 'Resignation Details';
$user_role = isset($user_role) ? $user_role : 'manager';
$user_name = isset($user_name) ? $user_name : 'Manager';
$this->load->view('templates/header');
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="ems-card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 30px; color: #333;">
                <i class="fas fa-file-alt"></i> Resignation Details
            </h3>

            <!-- Employee Info -->
            <div class="card" style="border: none; background: #f8f9fa; padding: 25px; margin-bottom: 25px; border-radius: 12px;">
                <h6 style="font-weight: 700; margin-bottom: 20px;">
                    <i class="fas fa-user"></i> Employee Information
                </h6>
                <div class="row">
                    <div class="col-md-6">
                        <p style="margin: 8px 0;"><strong>Name:</strong> <?= isset($employee->emp_name) ? $employee->emp_name : 'Rajesh Kumar'; ?></p>
                        <p style="margin: 8px 0;"><strong>Employee Code:</strong> <?= isset($employee->emp_code) ? $employee->emp_code : 'EMP-1234'; ?></p>
                        <p style="margin: 8px 0;"><strong>Designation:</strong> <?= isset($employee->designation) ? $employee->designation : 'Sr. Developer'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p style="margin: 8px 0;"><strong>Department:</strong> <?= isset($employee->department) ? $employee->department : 'IT'; ?></p>
                        <p style="margin: 8px 0;"><strong>Joining Date:</strong> <?= isset($employee->joining_date) ? date('d M Y', strtotime($employee->joining_date)) : '10 Jan 2022'; ?></p>
                        <p style="margin: 8px 0;"><strong>Manager:</strong> <?= isset($employee->manager_name) ? $employee->manager_name : 'Amit Singh'; ?></p>
                    </div>
                </div>
            </div>

            <!-- Resignation Info -->
            <div class="card" style="border: none; background: #fff; padding: 25px; margin-bottom: 25px; border-radius: 12px; border-left: 5px solid #ab2732;">
                <h6 style="font-weight: 700; margin-bottom: 20px;">
                    <i class="fas fa-file-signature"></i> Resignation Information
                </h6>
                <div class="row">
                    <div class="col-md-6">
                        <p style="margin: 8px 0;"><strong>Submission Date:</strong> <?= isset($resignation->resignation_date) ? date('d M Y', strtotime($resignation->resignation_date)) : '30 Jan 2026'; ?></p>
                        <p style="margin: 8px 0;"><strong>Reason:</strong> <?= isset($resignation->reason) ? ucfirst(str_replace('_', ' ', $resignation->reason)) : 'Better Opportunity'; ?></p>
                        <p style="margin: 8px 0;"><strong>Notice Period:</strong> <?= isset($resignation->notice_period) ? $resignation->notice_period : '60'; ?> Days</p>
                    </div>
                    <div class="col-md-6">
                        <p style="margin: 8px 0;"><strong>Proposed LWD:</strong> <?= isset($resignation->proposed_lwd) ? date('d M Y', strtotime($resignation->proposed_lwd)) : '15 Mar 2026'; ?></p>
                        <p style="margin: 8px 0;"><strong>Current Phase:</strong> <?= isset($resignation->current_phase) ? ucfirst($resignation->current_phase) : 'Calibration'; ?></p>
                        <p style="margin: 8px 0;">
                            <strong>Status:</strong> 
                            <?php 
                            $status = isset($resignation->status) ? $resignation->status : 'pending';
                            $badge_class = '';
                            if ($status == 'approved') {
                                $badge_class = 'background: linear-gradient(135deg, #28a745, #20c997);';
                            } elseif ($status == 'rejected') {
                                $badge_class = 'background: linear-gradient(135deg, #dc3545, #c82333);';
                            } else {
                                $badge_class = 'background: linear-gradient(135deg, #ffc107, #ffb300); color: #000;';
                            }
                            ?>
                            <span class="badge" style="<?= $badge_class ?> color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px;">
                                <?= strtoupper($status); ?>
                            </span>
                        </p>
                    </div>
                </div>

                <?php if(isset($resignation->comments) && !empty($resignation->comments)): ?>
                <hr style="margin: 20px 0;">
                <p style="margin: 8px 0;"><strong>Comments:</strong></p>
                <p style="margin: 8px 0; color: #666; font-style: italic;"><?= $resignation->comments; ?></p>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div class="card" style="border: none; background: #f8f9fa; padding: 25px; margin-bottom: 25px; border-radius: 12px;">
                <h6 style="font-weight: 700; margin-bottom: 20px;">
                    <i class="fas fa-bolt"></i> Quick Actions
                </h6>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('ExitManagement/noc'); ?>" class="btn btn-block" style="padding: 15px; background: #fff; border: 2px solid #17a2b8; color: #17a2b8; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-shield-alt" style="display: block; font-size: 24px; margin-bottom: 8px;"></i>
                            NOC Clearance
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('ExitManagement/exit_interview'); ?>" class="btn btn-block" style="padding: 15px; background: #fff; border: 2px solid #6c757d; color: #6c757d; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-comments" style="display: block; font-size: 24px; margin-bottom: 8px;"></i>
                            Exit Interview
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('ExitManagement/handover'); ?>" class="btn btn-block" style="padding: 15px; background: #fff; border: 2px solid #ffc107; color: #ffc107; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-upload" style="display: block; font-size: 24px; margin-bottom: 8px;"></i>
                            Handover Docs
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('ExitManagement/relieving_letter'); ?>" class="btn btn-block" style="padding: 15px; background: #fff; border: 2px solid #28a745; color: #28a745; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-certificate" style="display: block; font-size: 24px; margin-bottom: 8px;"></i>
                            Relieving Letter
                        </a>
                    </div>
                </div>
            </div>

            <!-- Back Button -->
            <div class="text-center">
                <a href="<?= base_url('ExitManagement/resignation_list'); ?>" class="btn btn-lg" style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px;">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>