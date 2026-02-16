<!DOCTYPE html>
<html>
<head>
    <title>Exit Management System - Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body { 
        background: linear-gradient(135deg, #FCE7C2 0%, #f5d9ad 100%);
        font-family: 'Montserrat', sans-serif;
        min-height: 100vh;
        padding: 20px 0;
    }

    .ems-container { 
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* ===== HEADER SECTION ===== */
    .ems-header {
        background: linear-gradient(135deg, #ab2732 0%, #e0525e 100%);
        padding: 35px 40px;
        border-radius: 20px;
        color: #fff;
        margin-bottom: 30px;
        box-shadow: 0 8px 25px rgba(171, 39, 50, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .ems-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .header-content { position: relative; z-index: 1; }
    
    .header-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .header-subtitle {
        font-size: 15px;
        opacity: 0.95;
        font-weight: 400;
    }
    
    .phase-badge {
        background: rgba(255, 255, 255, 0.25);
        padding: 15px 30px;
        border-radius: 15px;
        text-align: center;
        backdrop-filter: blur(10px);
    }
    
    .phase-number {
        font-size: 42px;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 5px;
    }
    
    .phase-name {
        font-size: 14px;
        font-weight: 500;
        opacity: 0.9;
    }

    /* ===== CARD STYLES ===== */
    .ems-card { 
        border-radius: 18px;
        border: none;
        background: #fff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
        transition: all 0.3s ease;
    }
    
    .ems-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    /* ===== TIMELINE STEPPER ===== */
    .timeline-card {
        padding: 35px 30px;
    }
    
    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: #333;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title i {
        color: #ab2732;
        font-size: 22px;
    }

    /* Enhanced Vertical Timeline */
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
    
    .timeline-step:last-child {
        margin-bottom: 0;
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
    
    .timeline-date {
        font-size: 12px;
        color: #999;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ===== TASK CARDS ===== */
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
    
    .task-card .card-body {
        padding: 25px;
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
    
    .task-title {
        font-size: 18px;
        font-weight: 700;
        color: #333;
        margin-bottom: 6px;
    }
    
    .task-desc {
        font-size: 14px;
        color: #777;
        margin: 0;
    }
    
    .task-action .btn {
        padding: 10px 25px;
        font-weight: 600;
        font-size: 13px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #ab2732, #e0525e);
        border: none;
    }
    
    .btn-danger:hover {
        background: linear-gradient(135deg, #8b1f29, #c0424e);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(171, 39, 50, 0.3);
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
    }

    /* ===== CLEARANCE STATUS ===== */
    .clearance-card {
        padding: 25px;
    }
    
    .status-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .status-item {
        padding: 15px 18px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background 0.2s ease;
    }
    
    .status-item:hover {
        background: #fafafa;
    }
    
    .status-item:last-child {
        border-bottom: none;
    }
    
    .status-label {
        font-weight: 600;
        color: #333;
        font-size: 15px;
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
    
    /* Stats Cards */
    .stat-card {
        background: linear-gradient(135deg, #fff, #f8f9fa);
        padding: 20px;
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
        font-size: 36px;
        font-weight: 800;
        color: #ab2732;
        line-height: 1;
        margin-bottom: 8px;
    }
    
    .stat-label {
        font-size: 13px;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ===== QUICK LINKS MENU ===== */
    .quick-links-section {
        margin-top: 40px;
        padding: 30px;
        background: rgba(255, 255, 255, 0.6);
        border-radius: 20px;
        backdrop-filter: blur(10px);
    }
    
    .menu-btn {
        padding: 20px;
        border-radius: 15px;
        font-weight: 600;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        text-align: center;
        display: block;
        color: #333;
        text-decoration: none;
        border: 2px solid transparent;
    }
    
    .menu-btn:hover {
        transform: translateY(-5px);
        text-decoration: none;
        background: linear-gradient(135deg, #fff, #fff5f5);
        border-color: #ab2732;
        box-shadow: 0 8px 25px rgba(171, 39, 50, 0.15);
        color: #ab2732;
    }
    
    .menu-btn i {
        font-size: 28px;
        display: block;
        margin-bottom: 10px;
        color: #ab2732;
    }
    
    .menu-btn-text {
        font-size: 14px;
        font-weight: 600;
    }

    /* Alert Box */
    .alert-custom {
        background: linear-gradient(135deg, #fff3cd, #ffeaa7);
        border-left: 5px solid #ffc107;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
    }
    
    .alert-custom i {
        color: #ff9800;
        font-size: 20px;
        margin-right: 10px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .ems-header { padding: 25px 20px; }
        .header-title { font-size: 22px; }
        .phase-number { font-size: 32px; }
        
        .timeline-vertical::before { left: 20px; }
        .timeline-marker { left: 0; width: 40px; height: 40px; font-size: 16px; }
        .timeline-step { padding-left: 60px; }
        
        .task-card .row { text-align: center; }
        .task-icon { margin: 0 auto 15px; }
        
        .menu-btn { padding: 18px; }
        .menu-btn i { font-size: 24px; }
    }
</style>
</head>
<body>

<div class="ems-container">

    <!-- ===== HEADER ===== -->
    <div class="ems-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="header-content">
                    <div class="header-title">
                        <i class="fas fa-briefcase"></i>
                        Exit Journey: <?= $employee_name ?? 'Rajesh Kumar'; ?>
                    </div>
                    <div class="header-subtitle">
                        Track your offboarding progress and complete pending formalities
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="phase-badge">
                    <div class="phase-number">Phase 2</div>
                    <div class="phase-name">Calibration Stage</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== STATS OVERVIEW ===== -->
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
                <div class="stat-label">Tasks Completed</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #ffc107;">
                <div class="stat-number" style="color: #ffc107;">33%</div>
                <div class="stat-label">NOC Clearance</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #17a2b8;">
                <div class="stat-number" style="color: #17a2b8;">15 Mar</div>
                <div class="stat-label">Last Working Day</div>
            </div>
        </div>
    </div>

    <!-- ===== TIMELINE ===== -->
    <div class="ems-card timeline-card">
        <div class="section-title">
            <i class="fas fa-route"></i>
            Exit Process Timeline
        </div>

        <div class="timeline-vertical">
            <!-- Step 1: Resignation Submitted -->
            <div class="timeline-step completed">
                <div class="timeline-marker">
                    <i class="fas fa-check"></i>
                </div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-file-signature"></i> Resignation Submitted
                    </div>
                    <div class="timeline-desc">
                        Member submitted resignation via portal
                    </div>
                    <div class="timeline-date">
                        <i class="far fa-calendar"></i> 30 Jan 2025 | 10:30 AM
                    </div>
                </div>
            </div>

            <!-- Step 2: Negotiation/Calibration -->
            <div class="timeline-step active">
                <div class="timeline-marker">2</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-comments"></i> Negotiation / Calibration
                    </div>
                    <div class="timeline-desc">
                        Discussion with leader regarding resignation and last working day
                    </div>
                    <div class="timeline-date">
                        <i class="far fa-clock"></i> In Progress
                    </div>
                </div>
            </div>

            <!-- Step 3: Acceptance with LWD -->
            <div class="timeline-step pending">
                <div class="timeline-marker">3</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-check-circle"></i> Acceptance with Last Working Day
                    </div>
                    <div class="timeline-desc">
                        Leader approves resignation and confirms exit date
                    </div>
                    <div class="timeline-date">
                        <i class="far fa-hourglass"></i> Awaiting approval
                    </div>
                </div>
            </div>

            <!-- Step 4: Farewell Email -->
            <div class="timeline-step pending">
                <div class="timeline-marker">4</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-envelope"></i> Farewell Email Notification
                    </div>
                    <div class="timeline-desc">
                        Auto-generated farewell email sent to team
                    </div>
                </div>
            </div>

            <!-- Step 5: Exit Interview & Handover -->
            <div class="timeline-step pending">
                <div class="timeline-marker">5</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-clipboard-list"></i> Exit Interview & Handover
                    </div>
                    <div class="timeline-desc">
                        Complete exit interview form and submit handover documentation
                    </div>
                </div>
            </div>

            <!-- Step 6: NOC Clearance -->
            <div class="timeline-step pending">
                <div class="timeline-marker">6</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-shield-alt"></i> NOC Clearance from All Sanghs
                    </div>
                    <div class="timeline-desc">
                        IT, Admin, Finance, HR clearances required
                    </div>
                </div>
            </div>

            <!-- Step 7: F&F Verification -->
            <div class="timeline-step pending">
                <div class="timeline-marker">7</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-file-invoice-dollar"></i> F&F Verification
                    </div>
                    <div class="timeline-desc">
                        Full & Final settlement verification by payroll team
                    </div>
                </div>
            </div>

            <!-- Step 8: F&F Dues Processing -->
            <div class="timeline-step pending">
                <div class="timeline-marker">8</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-money-check-alt"></i> F&F Dues Processing
                    </div>
                    <div class="timeline-desc">
                        Final settlement processed and credited
                    </div>
                </div>
            </div>

            <!-- Step 9: Relieving Letter -->
            <div class="timeline-step pending">
                <div class="timeline-marker">9</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        <i class="fas fa-certificate"></i> Experience / Relieving Letter Issuance
                    </div>
                    <div class="timeline-desc">
                        Final documents generated and emailed to member
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- ===== LEFT: PENDING TASKS ===== -->
        <div class="col-lg-8">
            <div class="section-title">
                <i class="fas fa-tasks"></i>
                Action Required
            </div>

            <!-- Alert for pending action -->
            <div class="alert-custom">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Attention:</strong> Please complete the following tasks to proceed with your exit process.
            </div>

            <!-- Exit Interview -->
            <div class="ems-card task-card" onclick="window.location='<?= base_url('ExitManagement/exit_interview') ?>'">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 col-12">
                            <div class="task-icon">
                                <i class="fa fa-file-lines"></i>
                            </div>
                        </div>

                        <div class="col-md-7 col-12">
                            <div class="task-title">Exit Interview Form</div>
                            <p class="task-desc">Share your feedback to help us improve workplace experience</p>
                        </div>

                        <div class="col-md-3 col-12 task-action text-right">
                            <a href="<?= base_url('ExitManagement/exit_interview') ?>" class="btn btn-danger">
                                <i class="fas fa-play"></i> START NOW
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Handover Documentation -->
            <div class="ems-card task-card" onclick="window.location='<?= base_url('ExitManagement/handover') ?>'">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 col-12">
                            <div class="task-icon">
                                <i class="fa fa-sync"></i>
                            </div>
                        </div>

                        <div class="col-md-7 col-12">
                            <div class="task-title">Handover Documentation</div>
                            <p class="task-desc">Submit pending work list, credentials, and access details</p>
                        </div>

                        <div class="col-md-3 col-12 task-action text-right">
                            <a href="<?= base_url('ExitManagement/handover') ?>" class="btn btn-danger">
                                <i class="fas fa-upload"></i> UPLOAD
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NOC Status -->
            <div class="ems-card task-card" onclick="window.location='<?= base_url('ExitManagement/noc') ?>'">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 col-12">
                            <div class="task-icon">
                                <i class="fa fa-shield-halved"></i>
                            </div>
                        </div>

                        <div class="col-md-7 col-12">
                            <div class="task-title">NOC Clearance Status</div>
                            <p class="task-desc">Track clearance from all departments</p>
                        </div>

                        <div class="col-md-3 col-12 task-action text-right">
                            <a href="<?= base_url('ExitManagement/noc') ?>" class="btn btn-danger">
                                <i class="fas fa-eye"></i> VIEW STATUS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== RIGHT: CLEARANCE STATUS ===== -->
        <div class="col-lg-4">
            <div class="section-title">
                <i class="fas fa-shield-check"></i>
                NOC Clearance Status
            </div>

            <div class="ems-card clearance-card">
                <ul class="status-list">
                    <li class="status-item">
                        <span class="status-label">
                            <i class="fas fa-laptop-code"></i> IT Sangh
                        </span>
                        <span class="badge-green">
                            <i class="fas fa-check"></i> CLEARED
                        </span>
                    </li>

                    <li class="status-item">
                        <span class="status-label">
                            <i class="fas fa-building"></i> Admin Sangh
                        </span>
                        <span class="badge-yellow">
                            <i class="fas fa-clock"></i> PENDING
                        </span>
                    </li>

                    <li class="status-item">
                        <span class="status-label">
                            <i class="fas fa-coins"></i> Finance Sangh
                        </span>
                        <span class="badge-gray">
                            <i class="fas fa-hourglass"></i> AWAITED
                        </span>
                    </li>

                    <li class="status-item">
                        <span class="status-label">
                            <i class="fas fa-users"></i> HR Sangh
                        </span>
                        <span class="badge-gray">
                            <i class="fas fa-hourglass"></i> AWAITED
                        </span>
                    </li>
                </ul>

                <div class="download-section" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); padding: 20px; border-radius: 12px; margin-top: 20px; text-align: center;">
                    <p style="font-size: 13px; color: #666; margin-bottom: 15px;">
                        <i class="fas fa-info-circle"></i> 
                        Final documents will be available after 100% NOC clearance
                    </p>
                    <button class="btn btn-secondary btn-block" disabled style="background: #ddd; border: none; color: #999; font-weight: 600; padding: 12px; border-radius: 10px;">
                        <i class="fa fa-download"></i> Download Relieving Letter
                    </button>
                </div>
            </div>

            <!-- Contact Support -->
            <div class="ems-card" style="padding: 20px; text-align: center;">
                <h6 style="font-weight: 700; margin-bottom: 15px;">
                    <i class="fas fa-headset"></i> Need Help?
                </h6>
                <p style="font-size: 13px; color: #666; margin-bottom: 15px;">
                    Contact HR for any queries or support
                </p>
                <a href="mailto:hr@company.com" class="btn btn-success btn-sm" style="border-radius: 8px;">
                    <i class="fas fa-envelope"></i> Contact HR Team
                </a>
            </div>
        </div>
    </div>

    <!-- ===== QUICK ACCESS MENU ===== -->
    <div class="quick-links-section">
        <div class="section-title">
            <i class="fa-solid fa-layer-group"></i>
            All Exit Module Pages
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement') ?>" class="menu-btn">
                    <i class="fa-solid fa-gauge-high"></i>
                    <div class="menu-btn-text">Dashboard</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/flow') ?>" class="menu-btn">
                    <i class="fa-solid fa-route"></i>
                    <div class="menu-btn-text">Exit Flow</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/submit_resignation') ?>" class="menu-btn">
                    <i class="fa-solid fa-file-signature"></i>
                    <div class="menu-btn-text">Submit Resignation</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/resignation_list') ?>" class="menu-btn">
                    <i class="fa-solid fa-list"></i>
                    <div class="menu-btn-text">Resignation List</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/resignation_details') ?>" class="menu-btn">
                    <i class="fa-solid fa-file-lines"></i>
                    <div class="menu-btn-text">Resignation Details</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/exit_interview') ?>" class="menu-btn">
                    <i class="fa-solid fa-comments"></i>
                    <div class="menu-btn-text">Exit Interview</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/handover') ?>" class="menu-btn">
                    <i class="fa-solid fa-upload"></i>
                    <div class="menu-btn-text">Handover Docs</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/noc') ?>" class="menu-btn">
                    <i class="fa-solid fa-shield-halved"></i>
                    <div class="menu-btn-text">NOC Clearance</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/farewell') ?>" class="menu-btn">
                    <i class="fa-solid fa-hand-peace"></i>
                    <div class="menu-btn-text">Farewell Email</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/relieving_letter') ?>" class="menu-btn">
                    <i class="fa-solid fa-file-pdf"></i>
                    <div class="menu-btn-text">Relieving Letter</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/fnf_settlement') ?>" class="menu-btn">
                    <i class="fa-solid fa-money-check-alt"></i>
                    <div class="menu-btn-text">F&F Settlement</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <a href="<?= base_url('ExitManagement/reports') ?>" class="menu-btn">
                    <i class="fa-solid fa-chart-bar"></i>
                    <div class="menu-btn-text">Exit Reports</div>
                </a>
            </div>
        </div>
    </div>

</div>

</body>
</html>