<?php
$page_title = 'Relieving Letter';
$user_role = isset($user_role) ? $user_role : 'employee';
$user_name = isset($user_name) ? $user_name : 'Employee';
$this->load->view('templates/header');
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="ems-card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 20px; color: #333; text-align: center;">
                <i class="fas fa-certificate"></i> Relieving Letter
            </h3>

            <!-- Document Preview -->
            <div class="card" style="border: 2px solid #ab2732; padding: 50px; margin: 30px 0; background: #fff; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                
                <!-- Company Header -->
                <div style="text-align: center; margin-bottom: 40px;">
                    <h4 style="color: #ab2732; font-weight: 700; margin-bottom: 10px;">COMPANY NAME</h4>
                    <p style="margin: 0; font-size: 13px; color: #666;">
                        Address Line 1, Address Line 2<br>
                        City, State - Pincode<br>
                        Phone: +91-XXXXXXXXXX | Email: hr@company.com
                    </p>
                </div>

                <hr style="border-top: 2px solid #ab2732; margin: 30px 0;">

                <h5 style="text-align: center; font-weight: 700; margin: 30px 0;">
                    RELIEVING LETTER
                </h5>

                <div style="text-align: right; margin-bottom: 20px;">
                    <strong>Date:</strong> <?= date('d F Y'); ?>
                </div>

                <p style="margin-bottom: 15px;"><strong>To,</strong></p>
                <p style="margin-bottom: 30px;">
                    <strong><?= isset($employee_name) ? $employee_name : 'Employee Name'; ?></strong><br>
                    Employee ID: <?= isset($emp_code) ? $emp_code : 'EMP-XXXX'; ?>
                </p>

                <p style="line-height: 1.8; text-align: justify;">
                    This is to certify that <strong><?= isset($employee_name) ? $employee_name : 'Employee Name'; ?></strong> 
                    was employed with our organization as <strong><?= isset($designation) ? $designation : 'Designation'; ?></strong> 
                    in the <strong><?= isset($department) ? $department : 'Department'; ?></strong> department.
                </p>

                <p style="line-height: 1.8; text-align: justify;">
                    <?= isset($employee_name) ? explode(' ', $employee_name)[0] : 'The employee'; ?> joined us on 
                    <strong><?= isset($joining_date) ? date('d F Y', strtotime($joining_date)) : 'DD Month YYYY'; ?></strong> 
                    and worked with us till <strong><?= isset($lwd) ? date('d F Y', strtotime($lwd)) : 'DD Month YYYY'; ?></strong>.
                </p>

                <p style="line-height: 1.8; text-align: justify;">
                    During the tenure with our organization, we found <?= isset($employee_name) ? explode(' ', $employee_name)[0] : 'them'; ?> 
                    to be sincere, hardworking, and dedicated to their responsibilities. <?= isset($employee_name) ? explode(' ', $employee_name)[0] : 'They'; ?> 
                    has been relieved from all duties and responsibilities effective from the last working day mentioned above.
                </p>

                <p style="line-height: 1.8; text-align: justify;">
                    We wish <?= isset($employee_name) ? explode(' ', $employee_name)[0] : 'them'; ?> all the best for future endeavors.
                </p>

                <div style="margin-top: 50px;">
                    <p style="margin-bottom: 5px;"><strong>For [COMPANY NAME]</strong></p>
                    <div style="margin: 40px 0 10px 0; border-bottom: 1px solid #000; width: 200px;"></div>
                    <p style="margin: 0;"><strong>Authorized Signatory</strong></p>
                    <p style="margin: 0; font-size: 13px; color: #666;">HR Manager</p>
                </div>

            </div>

            <!-- Buttons -->
            <div class="text-center" style="margin-top: 30px;">
                <button type="button" class="btn btn-lg" onclick="window.print()" style="background: linear-gradient(135deg, #28a745, #20c997); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px;">
                    <i class="fas fa-print"></i> Print Letter
                </button>
                <button type="button" class="btn btn-lg" style="background: linear-gradient(135deg, #17a2b8, #138496); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px; margin-left: 10px;">
                    <i class="fas fa-download"></i> Download PDF
                </button>
                <a href="<?= base_url('ExitManagement/employee_dashboard'); ?>" class="btn btn-lg" style="background: #6c757d; color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px; margin-left: 10px;">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>