<?php
$page_title = 'Resignation List';
$user_role = isset($user_role) ? $user_role : 'manager';
$user_name = isset($user_name) ? $user_name : 'Manager';
$this->load->view('templates/header');
?>

<div class="ems-card" style="padding: 40px;">
    <h3 style="font-weight: 700; margin-bottom: 30px; color: #333;">
        <i class="fas fa-list"></i> 
        <?php 
        if ($user_role == 'admin') {
            echo 'All Resignations';
        } elseif ($user_role == 'manager') {
            echo 'Team Resignations';
        } else {
            echo 'My Resignations';
        }
        ?>
    </h3>

    <!-- Filter Options -->
    <div class="row mb-4">
        <div class="col-md-3">
            <select class="form-control" id="statusFilter" style="border-radius: 10px; padding: 12px;">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control" id="searchBox" placeholder="Search by name/code..." style="border-radius: 10px; padding: 12px;">
        </div>
        <div class="col-md-6 text-right">
            <?php if ($user_role == 'employee'): ?>
            <a href="<?= base_url('ExitManagement/submit_resignation'); ?>" class="btn" style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff; border: none; padding: 12px 30px; font-weight: 600; border-radius: 10px;">
                <i class="fas fa-plus"></i> Submit New Resignation
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Resignations Table -->
    <div class="table-responsive">
        <table class="table" style="background: #fff; border-radius: 12px; overflow: hidden;">
            <thead style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff;">
                <tr>
                    <th style="padding: 15px; border: none;">#</th>
                    <?php if ($user_role != 'employee'): ?>
                    <th style="padding: 15px; border: none;">Employee</th>
                    <th style="padding: 15px; border: none;">Designation</th>
                    <?php endif; ?>
                    <th style="padding: 15px; border: none;">Submission Date</th>
                    <th style="padding: 15px; border: none;">LWD</th>
                    <th style="padding: 15px; border: none;">Reason</th>
                    <th style="padding: 15px; border: none;">Status</th>
                    <th style="padding: 15px; border: none;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Sample Row - Replace with dynamic data -->
                <tr style="border-bottom: 1px solid #f0f0f0;">
                    <td style="padding: 15px;">1</td>
                    <?php if ($user_role != 'employee'): ?>
                    <td style="padding: 15px;">
                        <strong>Rajesh Kumar</strong><br>
                        <small class="text-muted">EMP-1234</small>
                    </td>
                    <td style="padding: 15px;">Sr. Developer</td>
                    <?php endif; ?>
                    <td style="padding: 15px;">30 Jan 2026</td>
                    <td style="padding: 15px;">15 Mar 2026</td>
                    <td style="padding: 15px;"><small>Better Opportunity</small></td>
                    <td style="padding: 15px;">
                        <span class="badge" style="background: linear-gradient(135deg, #ffc107, #ffb300); color: #000; padding: 6px 14px; border-radius: 20px; font-size: 12px;">
                            PENDING
                        </span>
                    </td>
                    <td style="padding: 15px;">
                        <a href="<?= base_url('ExitManagement/resignation_details'); ?>" class="btn btn-sm" style="background: linear-gradient(135deg, #17a2b8, #138496); color: #fff; border: none; padding: 6px 15px; border-radius: 8px; font-weight: 600;">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <?php if ($user_role == 'manager' || $user_role == 'admin'): ?>
                        <button class="btn btn-sm" style="background: linear-gradient(135deg, #28a745, #20c997); color: #fff; border: none; padding: 6px 15px; border-radius: 8px; font-weight: 600; margin-left: 5px;">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- Empty State -->
                <tr id="emptyState" style="display: none;">
                    <td colspan="<?= ($user_role != 'employee') ? '8' : '6'; ?>" style="padding: 40px; text-align: center;">
                        <i class="fas fa-inbox" style="font-size: 48px; color: #ddd; display: block; margin-bottom: 15px;"></i>
                        <p style="color: #999; margin: 0;">No resignations found</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchBox').addEventListener('keyup', function() {
    // Add search logic here
});

// Filter functionality
document.getElementById('statusFilter').addEventListener('c