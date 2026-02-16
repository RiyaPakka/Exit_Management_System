<?php
$page_title = 'NOC Clearance Status';
$user_role = isset($user_role) ? $user_role : 'employee';
$user_name = isset($user_name) ? $user_name : 'Employee';
$this->load->view('templates/header');
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="ems-card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 10px; color: #333;">
                <i class="fas fa-shield-check"></i> NOC Clearance Status
            </h3>
            <p style="color: #666; margin-bottom: 30px;">
                Track your clearance status from all departments (Email-based approval process)
            </p>

            <!-- Email Process Info -->
            <div class="alert" style="background: linear-gradient(135deg, #fff3cd, #ffeaa7); border-left: 5px solid #ffc107; margin-bottom: 30px;">
                <h6 style="font-weight: 700; margin-bottom: 10px;">
                    <i class="fas fa-envelope"></i> Email-Based Approval Process
                </h6>
                <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                    <li>Email requests sent to respective department heads</li>
                    <li>They will approve/reject via email link</li>
                    <li>Status updates automatically in the system</li>
                    <li>You'll receive notification on each approval</li>
                </ul>
            </div>

            <!-- NOC Progress -->
            <div class="card" style="border: none; background: #f8f9fa; padding: 25px; margin-bottom: 30px; border-radius: 12px;">
                <h6 style="font-weight: 700; margin-bottom: 20px;">Overall Progress</h6>
                <div class="progress" style="height: 30px; border-radius: 15px;">
                    <div class="progress-bar" style="width: 25%; background: linear-gradient(135deg, #28a745, #20c997); font-weight: 600;">
                        25% Complete (1/4)
                    </div>
                </div>
            </div>

            <!-- Clearance Table -->
            <div class="table-responsive">
                <table class="table" style="background: #fff; border-radius: 12px; overflow: hidden;">
                    <thead style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff;">
                        <tr>
                            <th style="padding: 15px; border: none;">Department (Sangh)</th>
                            <th style="padding: 15px; border: none;">Responsible Person</th>
                            <th style="padding: 15px; border: none;">Email Sent</th>
                            <th style="padding: 15px; border: none;">Status</th>
                            <th style="padding: 15px; border: none;">Cleared On</th>
                            <th style="padding: 15px; border: none;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- IT Sangh -->
                        <tr style="border-bottom: 1px solid #f0f0f0;">
                            <td style="padding: 15px;">
                                <i class="fas fa-laptop-code" style="color: #ab2732; margin-right: 8px;"></i>
                                <strong>IT Sangh</strong>
                            </td>
                            <td style="padding: 15px;">Ujjwal Agarwal<br><small class="text-muted">it.head@company.com</small></td>
                            <td style="padding: 15px;"><small class="text-muted">10 Feb 2026</small></td>
                            <td style="padding: 15px;">
                                <span class="badge" style="background: linear-gradient(135deg, #28a745, #20c997); color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px;">
                                    <i class="fas fa-check"></i> CLEARED
                                </span>
                            </td>
                            <td style="padding: 15px;"><small>10 Feb 2026</small></td>
                            <td style="padding: 15px;"><small class="text-muted">All assets returned</small></td>
                        </tr>

                        <!-- Admin Sangh -->
                        <tr style="border-bottom: 1px solid #f0f0f0;">
                            <td style="padding: 15px;">
                                <i class="fas fa-building" style="color: #ab2732; margin-right: 8px;"></i>
                                <strong>Admin Sangh</strong>
                            </td>
                            <td style="padding: 15px;">Abhijeet Ganguly<br><small class="text-muted">admin.head@company.com</small></td>
                            <td style="padding: 15px;"><small class="text-muted">10 Feb 2026</small></td>
                            <td style="padding: 15px;">
                                <span class="badge" style="background: linear-gradient(135deg, #ffc107, #ffb300); color: #000; padding: 6px 14px; border-radius: 20px; font-size: 12px;">
                                    <i class="fas fa-clock"></i> PENDING
                                </span>
                            </td>
                            <td style="padding: 15px;">-</td>
                            <td style="padding: 15px;"><small class="text-muted">Awaiting approval</small></td>
                        </tr>

                        <!-- Finance Sangh -->
                        <tr style="border-bottom: 1px solid #f0f0f0;">
                            <td style="padding: 15px;">
                                <i class="fas fa-coins" style="color: #ab2732; margin-right: 8px;"></i>
                                <strong>Finance Sangh</strong>
                            </td>
                            <td style="padding: 15px;">T. Bharti<br><small class="text-muted">finance.head@company.com</small></td>
                            <td style="padding: 15px;"><small class="text-muted">Email not sent</small></td>
                            <td style="padding: 15px;">
                                <span class="badge" style="background: linear-gradient(135deg, #6c757d, #5a6268); color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px;">
                                    <i class="fas fa-hourglass"></i> AWAITED
                                </span>
                            </td>
                            <td style="padding: 15px;">-</td>
                            <td style="padding: 15px;"><small class="text-muted">Previous step pending</small></td>
                        </tr>

                        <!-- HR Sangh -->
                        <tr>
                            <td style="padding: 15px;">
                                <i class="fas fa-users" style="color: #ab2732; margin-right: 8px;"></i>
                                <strong>HR Sangh</strong>
                            </td>
                            <td style="padding: 15px;">Neha Kapoor<br><small class="text-muted">hr.head@company.com</small></td>
                            <td style="padding: 15px;"><small class="text-muted">Email not sent</small></td>
                            <td style="padding: 15px;">
                                <span class="badge" style="background: linear-gradient(135deg, #6c757d, #5a6268); color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px;">
                                    <i class="fas fa-hourglass"></i> AWAITED
                                </span>
                            </td>
                            <td style="padding: 15px;">-</td>
                            <td style="padding: 15px;"><small class="text-muted">Previous steps pending</small></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Action Buttons -->
            <div class="text-center" style="margin-top: 30px;">
                <a href="<?= base_url('ExitManagement/employee_dashboard'); ?>" class="btn btn-lg" style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px;">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>