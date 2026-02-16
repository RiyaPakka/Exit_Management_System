<?php
// Controller se data aa raha hai
$page_title = 'Team Exit Management - Manager Dashboard';
$user_role = 'manager';
$user_name = isset($manager_name) ? $manager_name : 'Manager';
$this->load->view('templates/header');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Team Exit Management - Manager Dashboard</title>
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

    /* ===== HEADER ===== */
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

    .ems-card { 
        border-radius: 18px;
        border: none;
        background: #fff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
        transition: all 0.3s ease;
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
    
    .section-title i { color: #ab2732; font-size: 22px; }

    /* Stats Cards */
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

    /* Table Styles */
    .table-custom {
        margin: 0;
    }
    
    .table-custom thead {
        background: linear-gradient(135deg, #ab2732, #e0525e);
        color: #fff;
    }
    
    .table-custom thead th {
        border: none;
        font-weight: 600;
        padding: 15px;
        font-size: 14px;
    }
    
    .table-custom tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-custom tbody tr:hover {
        background: #f8f9fa;
        transform: scale(1.01);
    }
    
    .table-custom tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    /* Badges */
    .badge-pending {
        background: linear-gradient(135deg, #ffc107, #ffb300);
        color: #000;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-approved {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-rejected {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: #fff;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Buttons */
    .btn-sm {
        padding: 6px 15px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        margin: 0 3px;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
        border: none;
    }
    
    .btn-info {
        background: linear-gradient(135deg, #17a2b8, #138496);
        border: none;
    }

    .alert-info {
        background: linear-gradient(135deg, #d1ecf1, #bee5eb);
        border-left: 5px solid #17a2b8;
        color: #0c5460;
        border-radius: 12px;
    }
</style>
</head>
<body>

<div class="ems-container">

    <!-- HEADER -->
    <div class="ems-header">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="header-content">
                    <div class="header-title">
                        <i class="fas fa-users-cog"></i>
                        Team Exit Management Dashboard
                    </div>
                    <div class="header-subtitle">
                        Welcome, Amit Singh (Manager) | Manage team resignations and approvals
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STATS -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="ems-card stat-card">
                <div class="stat-number">5</div>
                <div class="stat-label">Pending Approvals</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #28a745;">
                <div class="stat-number" style="color: #28a745;">12</div>
                <div class="stat-label">Active Exits</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #ffc107;">
                <div class="stat-number" style="color: #ffc107;">3</div>
                <div class="stat-label">Handover Pending</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #17a2b8;">
                <div class="stat-number" style="color: #17a2b8;">8</div>
                <div class="stat-label">Completed (This Month)</div>
            </div>
        </div>
    </div>

    <!-- PENDING RESIGNATIONS -->
    <div class="ems-card" style="padding: 30px;">
        <div class="section-title">
            <i class="fas fa-clipboard-list"></i>
            Pending Resignation Approvals
        </div>

        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <strong>Action Required:</strong> Review and approve/reject resignation requests from your team members
        </div>

        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Employee Name</th>
                        <th>Designation</th>
                        <th>Submission Date</th>
                        <th>Notice Period</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>Rajesh Kumar</strong><br>
                            <small class="text-muted">EMP-001234</small>
                        </td>
                        <td>Sr. Developer</td>
                        <td>30 Jan 2025</td>
                        <td>60 Days</td>
                        <td>Better Opportunity</td>
                        <td><span class="badge-pending">PENDING</span></td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-times"></i> Reject
                            </button>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Priya Sharma</strong><br>
                            <small class="text-muted">EMP-001567</small>
                        </td>
                        <td>Business Analyst</td>
                        <td>28 Jan 2025</td>
                        <td>30 Days</td>
                        <td>Personal Reasons</td>
                        <td><span class="badge-pending">PENDING</span></td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-times"></i> Reject
                            </button>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Vikram Mehta</strong><br>
                            <small class="text-muted">EMP-002341</small>
                        </td>
                        <td>QA Engineer</td>
                        <td>25 Jan 2025</td>
                        <td>45 Days</td>
                        <td>Higher Studies</td>
                        <td><span class="badge-pending">PENDING</span></td>
                        <td>
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-times"></i> Reject
                            </button>
                            <button class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ACTIVE EXITS -->
    <div class="row">
        <div class="col-lg-6">
            <div class="ems-card" style="padding: 30px;">
                <div class="section-title">
                    <i class="fas fa-user-clock"></i>
                    Active Exit Cases
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>LWD</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Anil Verma</strong></td>
                                <td>15 Feb 2025</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" style="width: 75%; background: linear-gradient(to right, #28a745, #20c997);">75%</div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Sneha Patil</strong></td>
                                <td>28 Feb 2025</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" style="width: 50%; background: linear-gradient(to right, #ffc107, #ffb300);">50%</div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Rohit Khanna</strong></td>
                                <td>10 Mar 2025</td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" style="width: 30%; background: linear-gradient(to right, #dc3545, #c82333);">30%</div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="ems-card" style="padding: 30px;">
                <div class="section-title">
                    <i class="fas fa-clipboard-check"></i>
                    Handover Approvals Pending
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Deepak Joshi</strong></td>
                                <td>02 Feb 2025</td>
                                <td>
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Kavita Iyer</strong></td>
                                <td>01 Feb 2025</td>
                                <td>
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Manish Gupta</strong></td>
                                <td>30 Jan 2025</td>
                                <td>
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="ems-card" style="padding: 30px;">
        <div class="section-title">
            <i class="fas fa-bolt"></i>
            Quick Actions
        </div>

        <div class="row">
            <div class="col-md-3 mb-3">
                <button class="btn btn-block" style="padding: 20px; background: linear-gradient(135deg, #fff, #f8f9fa); border: 2px solid #ab2732; border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-list" style="font-size: 24px; color: #ab2732; display: block; margin-bottom: 10px;"></i>
                    View All Resignations
                </button>
            </div>
            <div class="col-md-3 mb-3">
                <button class="btn btn-block" style="padding: 20px; background: linear-gradient(135deg, #fff, #f8f9fa); border: 2px solid #28a745; border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-chart-line" style="font-size: 24px; color: #28a745; display: block; margin-bottom: 10px;"></i>
                    Exit Reports
                </button>
            </div>
            <div class="col-md-3 mb-3">
                <button class="btn btn-block" style="padding: 20px; background: linear-gradient(135deg, #fff, #f8f9fa); border: 2px solid #17a2b8; border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-users" style="font-size: 24px; color: #17a2b8; display: block; margin-bottom: 10px;"></i>
                    Team Overview
                </button>
            </div>
            <div class="col-md-3 mb-3">
                <button class="btn btn-block" style="padding: 20px; background: linear-gradient(135deg, #fff, #f8f9fa); border: 2px solid #ffc107; border-radius: 12px; font-weight: 600;">
                    <i class="fas fa-cog" style="font-size: 24px; color: #ffc107; display: block; margin-bottom: 10px;"></i>
                    Settings
                </button>
            </div>
        </div>
    </div>

</div>

</body>
</html>