<?php
$page_title = 'Handover Documentation';
$user_role = 'employee';
$user_name = isset($employee_name) ? $employee_name : 'Employee';
$this->load->view('templates/header');
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="ems-card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 10px; color: #333;">
                <i class="fas fa-upload"></i> Handover Documentation
            </h3>
            <p style="color: #666; margin-bottom: 30px;">
                Please provide complete details of pending work and upload handover documents
            </p>

            <form action="<?= base_url('ExitManagement/handover'); ?>" method="POST" enctype="multipart/form-data" id="handoverForm">
                
                <!-- Pending Work Details -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-tasks"></i> Pending Work & Responsibilities <span class="text-danger">*</span>
                    </label>
                    <textarea name="pending_work" class="form-control" rows="5" required placeholder="List all pending tasks, ongoing projects, and responsibilities..." style="border-radius: 10px; padding: 15px;"></textarea>
                    <small class="text-muted">Provide detailed information about work that needs to be transferred</small>
                </div>

                <!-- Credentials & Access Details -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-key"></i> Credentials & Access Details <span class="text-danger">*</span>
                    </label>
                    <textarea name="credentials" class="form-control" rows="5" required placeholder="List all credentials, passwords, system access, tools, and resources..." style="border-radius: 10px; padding: 15px;"></textarea>
                    <small class="text-muted">Include details of systems, servers, databases, tools, accounts, etc.</small>
                </div>

                <!-- Important Contacts -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-address-book"></i> Important Contacts & Stakeholders
                    </label>
                    <textarea name="contacts" class="form-control" rows="3" placeholder="Client contacts, vendor details, internal stakeholders..." style="border-radius: 10px; padding: 15px;"></textarea>
                </div>

                <!-- File Upload -->
                <div class="card" style="border: 2px dashed #ab2732; background: #fff5f5; padding: 30px; margin: 25px 0; border-radius: 12px; text-align: center;">
                    <h6 style="font-weight: 700; margin-bottom: 15px; color: #ab2732;">
                        <i class="fas fa-file-upload" style="font-size: 36px; display: block; margin-bottom: 10px;"></i>
                        Upload Handover Document
                    </h6>
                    <input type="file" name="handover_file" id="handoverFile" class="form-control-file" accept=".pdf,.doc,.docx,.xls,.xlsx" required style="margin: 15px auto; max-width: 400px;">
                    <small class="text-muted">Accepted formats: PDF, DOC, DOCX, XLS, XLSX (Max 5MB)</small>
                </div>

                <!-- Checklist -->
                <div class="card" style="border: none; background: #f8f9fa; padding: 25px; margin: 25px 0; border-radius: 12px;">
                    <h6 style="font-weight: 700; margin-bottom: 20px;">
                        <i class="fas fa-check-square"></i> Handover Checklist
                    </h6>
                    <div class="form-check" style="margin: 10px 0;">
                        <input type="checkbox" class="form-check-input" id="check1" required>
                        <label class="form-check-label" for="check1">All pending tasks are documented</label>
                    </div>
                    <div class="form-check" style="margin: 10px 0;">
                        <input type="checkbox" class="form-check-input" id="check2" required>
                        <label class="form-check-label" for="check2">System credentials and access details provided</label>
                    </div>
                    <div class="form-check" style="margin: 10px 0;">
                        <input type="checkbox" class="form-check-input" id="check3" required>
                        <label class="form-check-label" for="check3">Important files and documents are backed up</label>
                    </div>
                    <div class="form-check" style="margin: 10px 0;">
                        <input type="checkbox" class="form-check-input" id="check4" required>
                        <label class="form-check-label" for="check4">Client/stakeholder contacts are shared</label>
                    </div>
                </div>

                <!-- Important Info -->
                <div class="alert" style="background: linear-gradient(135deg, #d1ecf1, #bee5eb); border-left: 5px solid #17a2b8;">
                    <i class="fas fa-info-circle"></i> <strong>Note:</strong> Your handover document will be reviewed and approved by your reporting manager before final clearance.
                </div>

                <!-- Buttons -->
                <div class="text-center" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px; min-width: 200px;">
                        <i class="fas fa-upload"></i> Upload Handover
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
// File upload validation
document.getElementById('handoverFile').addEventListener('change', function() {
    const fileSize = this.files[0].size / 1024 / 1024; // in MB
    const fileName = this.files[0].name;
    const fileExt = fileName.split('.').pop().toLowerCase();
    
    if (fileSize > 5) {
        alert('File size must be less than 5MB');
        this.value = '';
        return false;
    }
    
    const allowedExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
    if (!allowedExts.includes(fileExt)) {
        alert('Please upload only PDF, DOC, DOCX, XLS, or XLSX files');
        this.value = '';
        return false;
    }
});

// Form validation
document.getElementById('handoverForm').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('.form-check-input[type="checkbox"]');
    let allChecked = true;
    
    checkboxes.forEach(function(checkbox) {
        if (!checkbox.checked) {
            allChecked = false;
        }
    });
    
    if (!allChecked) {
        e.preventDefault();
        alert('Please complete all checklist items');
        return false;
    }
    
    if (confirm('Are you sure you want to submit this handover document? Your manager will review it.')) {
        return true;
    } else {
        e.preventDefault();
        return false;
    }
});
</script>

<?php $this->load->view('templates/footer'); ?>