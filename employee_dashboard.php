<?php
$page_title = 'My Exit Journey - Employee Dashboard';
$user_role = 'employee';
$user_name = isset($employee_name) ? $employee_name : 'Employee';
$this->load->view('templates/header');
?>

<style>
    .stat-card {
        background: linear-gradient(135deg, #fff, #f8f9fa);
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        border-left: 5px solid #ab2732;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
    
    .stat-number {
        font-size: 42px;
        font-weight: 800;
        color: #ab2732;
        line-height: 1;
        margin-bottom: 10px;
    }
    
    .stat-label {
        font-size: 13px;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .timeline-vertical {
        position: relative;
        padding: 20px 0;
    }
    
    .timeline-vertical::before {
        content: '';
        position: absolute;
        left: 30px;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(to bottom, #28a745, #ab2732, #e0e0e0);
    }
    
    .timeline-step {
        position: relative;
        padding-left: 80px;
        margin-bottom: 30px;
    }
    
    .timeline-marker {
        position: absolute;
        left: 10px;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 18px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
        z-index: 2;
    }
    
    .timeline-step.completed .timeline-marker {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
    }
    
    .timeline-step.active .timeline-marker {
        background: linear-gradient(135deg, #ab2732, #e0525e);
        color: #fff;
        animation: pulse 2s infinite;
    }
    
    .timeline-step.pending .timeline-marker {
        background: #e0e0e0;
        color: #999;
    }
    
    @keyframes pulse {
        0%, 100% { box-shadow: 0 3px 10px rgba(171, 39, 50, 0.3); }
        50% { box-shadow: 0 3px 20px rgba(171, 39, 50, 0.6); }
    }
    
    .timeline-content {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #ddd;
    }
    
    .timeline-step.completed .timeline-content {
        border-left-color: #28a745;
        background: linear-gradient(to right, #f0fff4, #f8f9fa);
    }
    
    .timeline-step.active .timeline-content {
        border-left-color: #ab2732;
        background: linear-gradient(to right, #fff5f5, #f8f9fa);
    }
    
    .timeline-title {
        font-size: 16px;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
    }
    
    .timeline-desc {
        font-size: 13px;
        color: #666;
        margin-bottom: 0;
    }

    .task-card { 
        border-left: 5px solid #ab2732;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }
    
    .task-card:hover { 
        transform: translateX(8px);
        box-shadow: 0 8px 25px rgba(171, 39, 50, 0.15);
    }
    
    .task-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #fff5f5, #ffe5e7);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .task-icon i {
        font-size: 32px;
        color: #ab2732;
    }

    .badge-green { 
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-yellow { 
        background: linear-gradient(135deg, #ffc107, #ffb300);
        color: #000;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-gray { 
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: #fff;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-item {
        padding: 15px 18px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .status-label { font-weight: 600; color: #333; font-size: 15px; }
</style>

<!-- Page Header -->
<div class="ems-card" style="padding: 30px; background: linear-gradient(135deg, #ab2732 0%, #e0525e 100%); color: #fff;">
    <h2 style="font-weight: 700; margin-bottom: 10px;">
        <i class="fas fa-user-circle"></i> My Exit Journey
    </h2>
    <p style="margin: 0; opacity: 0.9;">
        Welcome, <?= $employee_name ?? 'Rajesh Kumar'; ?> | Complete your exit formalities smoothly
    </p>
</div>

<!-- Stats Overview -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="ems-card stat-card">
            <div class="stat-number">45</div>
            <div class="stat-label">Days Remaining</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="ems-card stat-card" style="border-left-color: #28a745;">
            <div class="stat-number" style="color: #28a745;">2/5</div>
            <div class="stat-label">Tasks Done</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="ems-card stat-card" style="border-left-color: #ffc107;">
            <div class="stat-number" style="color: #ffc107;">33%</div>
            <div class="stat-label">NOC Progress</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="ems-card stat-card" style="border-left-color: #17a2b8;">
            <div class="stat-number" style="color: #17a2b8;">15 Mar</div>
            <div class="stat-label">Last Working Day</div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left: Pending Tasks -->
    <div class="col-lg-8">
        <h4 style="font-weight: 700; margin-bottom: 20px; color: #333;">
            <i class="fas fa-clipboard-check"></i> My Pending Tasks
        </h4>

        <div class="alert" style="background: linear-gradient(135deg, #fff3cd, #ffeaa7); border-left: 5px solid #ffc107;">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Action Required:</strong> Please complete these tasks to proceed with your exit.
        </div>

 <!-- Exit Interview Task -->
<!-- <div class="ems-card task-card" onclick="window.location='<?= base_url('ExitManagement/exit_interview'); ?>'">
    <div class="card-body" style="padding: 25px;">
        <div class="row align-items-center">
            <div class="col-md-2">
                <div class="task-icon">
                    <i class="fa fa-comments"></i>
                </div>
            </div>
            <div class="col-md-7">
                <h5 style="font-weight: 700; margin-bottom: 6px;">Complete Exit Interview</h5>
                <p class="mb-0" style="font-size: 14px; color: #777;">Share your feedback about your experience</p>
            </div>
            <div class="col-md-3 text-right">
                <a href="<?= base_url('ExitManagement/exit_interview'); ?>" class="btn btn-danger" style="background: linear-gradient(135deg, #ab2732, #e0525e); border: none; padding: 10px 25px; font-weight: 600; border-radius: 10px;">
                    <i class="fas fa-play"></i> START
                </a>
            </div>
        </div>
    </div>
</div> -->

<!-- Handover Task -->
<!-- <div class="ems-card task-card" onclick="window.location='<?= base_url('ExitManagement/handover'); ?>'">
    <div class="card-body" style="padding: 25px;">
        <div class="row align-items-center">
            <div class="col-md-2">
                <div class="task-icon">
                    <i class="fa fa-upload"></i>
                </div>
            </div>
            <div class="col-md-7">
                <h5 style="font-weight: 700; margin-bottom: 6px;">Submit Handover Document</h5>
                <p class="mb-0" style="font-size: 14px; color: #777;">Upload pending work & access details</p>
            </div>
            <div class="col-md-3 text-right">
                <a href="<?= base_url('ExitManagement/handover'); ?>" class="btn btn-danger" style="background: linear-gradient(135deg, #ab2732, #e0525e); border: none; padding: 10px 25px; font-weight: 600; border-radius: 10px;">
                    <i class="fas fa-upload"></i> UPLOAD
                </a>
            </div>
        </div>
    </div>
</div> -->
<!-- View Resignation Details -->
<!-- <div class="ems-card task-card" onclick="window.location='<?= base_url('ExitManagement/resignation_details'); ?>'">
    <div class="card-body" style="padding: 25px;">
        <div class="row align-items-center">
            <div class="col-md-2">
                <div class="task-icon">
                    <i class="fa fa-file-circle-info"></i>
                </div>
            </div>
            <div class="col-md-7">
                <h5 style="font-weight: 700; margin-bottom: 6px;">Resignation Details</h5>
                <p class="mb-0" style="font-size: 14px; color: #777;">
                    Track your resignation status
                </p>
            </div>
            <div class="col-md-3 text-right">
                <a href="<?= base_url('ExitManagement/resignation_details'); ?>"
                   class="btn btn-danger"
                   style="background: linear-gradient(135deg, #ab2732, #e0525e); border: none; padding: 10px 25px; font-weight: 600; border-radius: 10px;">
                    <i class="fas fa-eye"></i> VIEW
                </a>
            </div>
        </div>
    </div>
</div> -->


<!-- STEP 1: RESIGNATION -->
<div class="ems-card task-card" 
     onclick="window.location='<?= base_url('ExitManagement/submit_resignation'); ?>'"
     style="cursor:pointer; border-left:8px solid <?= $resignation ? '#28a745' : '#ffc107' ?>;">

    <div class="card-body" style="padding: 25px;">
        <div class="row align-items-center">
            
            <div class="col-md-2">
                <div class="task-icon"><i class="fa fa-file-signature"></i></div>
            </div>

            <div class="col-md-7">
                <h5>Submit Resignation</h5>
                <p>Start the exit process by submitting resignation</p>
            </div>

            <div class="col-md-3 text-right">

                <?php if(!$resignation): ?>
                    <span class="badge bg-warning p-2">Pending</span><br><br>
                    <a href="<?= base_url('ExitManagement/submit_resignation'); ?>" class="btn btn-danger">
                        <i class="fas fa-play"></i> START
                    </a>

                <?php else: ?>
                    <span class="badge bg-success p-2">Completed</span><br><br>
                    <a href="<?= base_url('ExitManagement/submit_resignation'); ?>" class="btn btn-secondary">
                        <i class="fas fa-eye"></i> VIEW
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>
<!-- STEP 2: EXIT INTERVIEW -->

<div class="ems-card task-card"
     style="cursor:pointer; border-left:8px solid <?= $interview ? '#28a745' : '#ffc107' ?>;"
     onclick="<?= $resignation ? "window.location='".base_url('ExitManagement/exit_interview')."'" : "alert('Please complete Step 1 first')" ?>">

    <div class="card-body" style="padding: 25px;">
        <div class="row align-items-center">

            <div class="col-md-2"><div class="task-icon"><i class="fa fa-comments"></i></div></div>

            <div class="col-md-7">
                <h5>Exit Interview</h5>
                <p>Share your feedback</p>
            </div>

            <div class="col-md-3 text-right">

                <?php if(!$resignation): ?>
                    <span class="badge bg-secondary p-2">Locked</span>

                <?php elseif(!$interview): ?>
                    <span class="badge bg-warning p-2">Pending</span><br><br>
                    <a href="<?= base_url('ExitManagement/exit_interview'); ?>" class="btn btn-danger">
                        <i class="fas fa-play"></i> START
                    </a>

                <?php else: ?>
                    <span class="badge bg-success p-2">Completed</span><br><br>
                    <a href="<?= base_url('ExitManagement/exit_interview'); ?>" class="btn btn-secondary">
                        <i class="fas fa-eye"></i> VIEW
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>
<!-- STEP 3: HANDOVER BLOCK -->

<div class="ems-card task-card"
     style="cursor:pointer; border-left:8px solid <?= $handover ? '#28a745' : '#ffc107' ?>;"
     onclick="<?= $interview ? "window.location='".base_url('ExitManagement/handover')."'" : "alert('Please complete Step 2 first')" ?>">

    <div class="card-body" style="padding: 25px;">
        <div class="row align-items-center">

            <div class="col-md-2"><div class="task-icon"><i class="fa fa-upload"></i></div></div>

            <div class="col-md-7">
                <h5>Submit Handover Document</h5>
                <p>Upload pending work & access list</p>
            </div>

            <div class="col-md-3 text-right">

                <?php if(!$interview): ?>
                    <span class="badge bg-secondary p-2">Locked</span>

                <?php elseif(!$handover): ?>
                    <span class="badge bg-warning p-2">Pending</span><br><br>
                    <a href="<?= base_url('ExitManagement/handover'); ?>" class="btn btn-danger">
                        <i class="fas fa-upload"></i> UPLOAD
                    </a>

                <?php else: ?>
                    <span class="badge bg-success p-2">Completed</span><br><br>
                    <a href="<?= base_url('ExitManagement/handover'); ?>" class="btn btn-secondary">
                        <i class="fas fa-eye"></i> VIEW
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>

        <!-- Timeline -->
        <div class="ems-card" style="padding: 30px;">
            <h4 style="font-weight: 700; margin-bottom: 25px; color: #333;">
                <i class="fas fa-route"></i> My Exit Timeline
            </h4>

            <div class="timeline-vertical">
                <div class="timeline-step completed">
                    <div class="timeline-marker"><i class="fas fa-check"></i></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Resignation Submitted</div>
                        <div class="timeline-desc">30 Jan 2025 | 10:30 AM</div>
                    </div>
                </div>

                <div class="timeline-step active">
                    <div class="timeline-marker">2</div>
                    <div class="timeline-content">
                        <div class="timeline-title">Calibration in Progress</div>
                        <div class="timeline-desc">Discussion with your manager</div>
                    </div>
                </div>

                <div class="timeline-step pending">
                    <div class="timeline-marker">3</div>
                    <div class="timeline-content">
                        <div class="timeline-title">Acceptance & LWD Confirmation</div>
                        <div class="timeline-desc">Awaiting manager approval</div>
                    </div>
                </div>

                <div class="timeline-step pending">
                    <div class="timeline-marker">4</div>
                    <div class="timeline-content">
                        <div class="timeline-title">Exit Formalities</div>
                        <div class="timeline-desc">Interview, Handover, NOC</div>
                    </div>
                </div>

                <div class="timeline-step pending">
                    <div class="timeline-marker">5</div>
                    <div class="timeline-content">
                        <div class="timeline-title">F&F Settlement & Documents</div>
                        <div class="timeline-desc">Final clearance & relieving letter</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: NOC & Info -->
    <div class="col-lg-4">
        <h4 style="font-weight: 700; margin-bottom: 20px; color: #333;">
            <i class="fas fa-shield-check"></i> NOC Clearance Status
        </h4>

        <div class="ems-card" style="padding: 25px;">
            <ul style="list-style: none; padding: 0; margin: 0;">
                <li class="status-item">
                    <span class="status-label">
                        <i class="fas fa-laptop-code"></i> IT Sangh
                    </span>
                    <span class="badge-green">CLEARED</span>
                </li>
                <li class="status-item">
                    <span class="status-label">
                        <i class="fas fa-building"></i> Admin
                    </span>
                    <span class="badge-yellow">PENDING</span>
                </li>
                <li class="status-item">
                    <span class="status-label">
                        <i class="fas fa-coins"></i> Finance
                    </span>
                    <span class="badge-gray">AWAITED</span>
                </li>
                <li class="status-item" style="border-bottom: none;">
                    <span class="status-label">
                        <i class="fas fa-users"></i> HR
                    </span>
                    <span class="badge-gray">AWAITED</span>
                </li>
            </ul>
        </div>

        <!-- Important Dates -->
        <div class="ems-card" style="padding: 25px;">
            <h6 style="font-weight: 700; margin-bottom: 15px;">
                <i class="fas fa-calendar-alt"></i> Important Dates
            </h6>
            <div style="font-size: 14px; line-height: 2;">
                <div><strong>Resignation Date:</strong> 30 Jan 2025</div>
                <div><strong>Notice Period:</strong> 60 Days</div>
                <div><strong>Last Working Day:</strong> 15 Mar 2025</div>
            </div>
        </div>

        <!-- Help Card -->
        <div class="ems-card" style="padding: 20px; text-center;">
            <h6 style="font-weight: 700; margin-bottom: 10px;">
                <i class="fas fa-headset"></i> Need Help?
            </h6>
            <p style="font-size: 13px; color: #666; margin-bottom: 15px;">
                Contact HR for support
            </p>
            <a href="mailto:hr@company.com" class="btn btn-sm" style="background: #28a745; color: #fff; border-radius: 8px; padding: 8px 20px;">
                <i class="fas fa-envelope"></i> Contact HR
            </a>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>