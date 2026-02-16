<?php
$page_title = 'Exit Management System - Admin Dashboard';
$user_role = 'admin';
$user_name = isset($admin_name) ? $admin_name : 'HR Admin';
$this->load->view('templates/header');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exit Management System - Admin/HR Dashboard</title>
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
        max-width: 1600px;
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
        cursor: pointer;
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
        font-size: 14px;
    }
    
    .table-custom thead {
        background: linear-gradient(135deg, #ab2732, #e0525e);
        color: #fff;
    }
    
    .table-custom thead th {
        border: none;
        font-weight: 600;
        padding: 12px 10px;
        font-size: 13px;
    }
    
    .table-custom tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-custom tbody tr:hover {
        background: #f8f9fa;
    }
    
    .table-custom tbody td {
        padding: 12px 10px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    /* Badges */
    .badge-pending {
        background: linear-gradient(135deg, #ffc107, #ffb300);
        color: #000;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-approved {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-inprogress {
        background: linear-gradient(135deg, #17a2b8, #138496);
        color: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-completed {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }

    /* Buttons */
    .btn-sm {
        padding: 5px 12px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 6px;
        margin: 0 2px;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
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
    
    .btn-warning {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        border: none;
    }

    /* Tabs */
    .nav-tabs {
        border-bottom: 2px solid #ab2732;
    }
    
    .nav-tabs .nav-link {
        color: #666;
        font-weight: 600;
        border: none;
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
    }
    
    .nav-tabs .nav-link:hover {
        border-color: transparent;
        color: #ab2732;
    }
    
    .nav-tabs .nav-link.active {
        color: #ab2732;
        background: transparent;
        border-bottom: 3px solid #ab2732;
    }

    .action-btn-group {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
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
                        <i class="fas fa-user-shield"></i>
                        Exit Management System - Admin Dashboard
                    </div>
                    <div class="header-subtitle">
                        Welcome, Neha Kapoor (HR Admin) | Centralized exit management and compliance
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STATS -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="ems-card stat-card">
                <div class="stat-number">32</div>
                <div class="stat-label">Total Active Exits</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #ffc107;">
                <div class="stat-number" style="color: #ffc107;">15</div>
                <div class="stat-label">Pending Approvals</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #17a2b8;">
                <div class="stat-number" style="color: #17a2b8;">8</div>
                <div class="stat-label">NOC Pending</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #28a745;">
                <div class="stat-number" style="color: #28a745;">5</div>
                <div class="stat-label">F&F Pending</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #6c757d;">
                <div class="stat-number" style="color: #6c757d;">4</div>
                <div class="stat-label">Documents Pending</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 mb-3">
            <div class="ems-card stat-card" style="border-left-color: #28a745;">
                <div class="stat-number" style="color: #28a745;">47</div>
                <div class="stat-label">Completed (This Month)</div>
            </div>
        </div>
    </div>

    <!-- MAIN TABS -->
    <div class="ems-card" style="padding: 30px;">
        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#all-exits">
                    <i class="fas fa-list"></i> All Exits
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#noc-clearance">
                    <i class="fas fa-shield-alt"></i> NOC Clearance
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#fnf-settlement">
                    <i class="fas fa-money-check-alt"></i> F&F Settlement
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#documentation">
                    <i class="fas fa-file-pdf"></i> Documentation
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#initiate-exit">
                    <i class="fas fa-user-minus"></i> Initiate Exit
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#reports">
                    <i class="fas fa-chart-bar"></i> Reports
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <!-- ALL EXITS TAB -->
            <div id="all-exits" class="tab-pane fade show active">
                <div class="section-title">
                    <i class="fas fa-database"></i>
                    All Exit Cases
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Exit Type</th>
                                <th>Resignation Date</th>
                                <th>LWD</th>
                                <th>Current Phase</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>EMP-1234</td>
                                <td><strong>Rajesh Kumar</strong></td>
                                <td>Sr. Developer</td>
                                <td>IT</td>
                                <td><span class="badge-pending">Resignation</span></td>
                                <td>30 Jan 2025</td>
                                <td>15 Mar 2025</td>
                                <td>Calibration</td>
                                <td><span class="badge-inprogress">In Progress</span></td>
                                <td>
                                    <div class="action-btn-group">
                                        <button class="btn btn-info btn-sm" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-primary btn-sm" title="Timeline">
                                            <i class="fas fa-route"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>EMP-1567</td>
                                <td><strong>Priya Sharma</strong></td>
                                <td>Business Analyst</td>
                                <td>Operations</td>
                                <td><span class="badge-pending">Resignation</span></td>
                                <td>28 Jan 2025</td>
                                <td>28 Feb 2025</td>
                                <td>Exit Interview</td>
                                <td><span class="badge-inprogress">In Progress</span></td>
                                <td>
                                    <div class="action-btn-group">
                                        <button class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-primary btn-sm">
                                            <i class="fas fa-route"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>EMP-2341</td>
                                <td><strong>Vikram Mehta</strong></td>
                                <td>QA Engineer</td>
                                <td>Quality</td>
                                <td><span class="badge-pending">Resignation</span></td>
                                <td>25 Jan 2025</td>
                                <td>10 Mar 2025</td>
                                <td>NOC Clearance</td>
                                <td><span class="badge-pending">Pending</span></td>
                                <td>
                                    <div class="action-btn-group">
                                        <button class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-primary btn-sm">
                                            <i class="fas fa-route"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>EMP-3456</td>
                                <td><strong>Ramesh Gupta</strong></td>
                                <td>Manager</td>
                                <td>Sales</td>
                                <td><span class="badge-approved">Retirement</span></td>
                                <td>-</td>
                                <td>31 Mar 2025</td>
                                <td>Documentation</td>
                                <td><span class="badge-approved">Approved</span></td>
                                <td>
                                    <div class="action-btn-group">
                                        <button class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-success btn-sm">
                                            <i class="fas fa-file-pdf"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>EMP-4567</td>
                                <td><strong>Sneha Patil</strong></td>
                                <td>HR Executive</td>
                                <td>HR</td>
                                <td><span class="badge-pending">Resignation</span></td>
                                <td>20 Jan 2025</td>
                                <td>20 Feb 2025</td>
                                <td>F&F Processing</td>
                                <td><span class="badge-inprogress">In Progress</span></td>
                                <td>
                                    <div class="action-btn-group">
                                        <button class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-warning btn-sm">
                                            <i class="fas fa-money-check-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- NOC CLEARANCE TAB -->
            <div id="noc-clearance" class="tab-pane fade">
                <div class="section-title">
                    <i class="fas fa-shield-check"></i>
                    NOC Clearance Management
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>IT Sangh</th>
                                <th>Admin Sangh</th>
                                <th>Finance Sangh</th>
                                <th>HR Sangh</th>
                                <th>Overall Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Rajesh Kumar</strong><br><small>EMP-1234</small></td>
                                <td><span class="badge-approved">Cleared</span></td>
                                <td><span class="badge-pending">Pending</span></td>
                                <td><span class="badge-pending">Pending</span></td>
                                <td><span class="badge-pending">Pending</span></td>
                                <td><span class="badge-inprogress">25% Complete</span></td>
                                <td>
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-sync"></i> Update
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Priya Sharma</strong><br><small>EMP-1567</small></td>
                                <td><span class="badge-approved">Cleared</span></td>
                                <td><span class="badge-approved">Cleared</span></td>
                                <td><span class="badge-pending">Pending</span></td>
                                <td><span class="badge-approved">Cleared</span></td>
                                <td><span class="badge-inprogress">75% Complete</span></td>
                                <td>
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-sync"></i> Update
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Vikram Mehta</strong><br><small>EMP-2341</small></td>
                                <td><span class="badge-approved">Cleared</span></td>
                                <td><span class="badge-approved">Cleared</span></td>
                                <td><span class="badge-approved">Cleared</span></td>
                                <td><span class="badge-approved">Cleared</span></td>
                                <td><span class="badge-approved">100% Complete</span></td>
                                <td>
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Verified
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- F&F SETTLEMENT TAB -->
            <div id="fnf-settlement" class="tab-pane fade">
                <div class="section-title">
                    <i class="fas fa-coins"></i>
                    Full & Final Settlement
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>LWD</th>
                                <th>Notice Recovery</th>
                                <th>Leave Balance</th>
                                <th>Other Dues</th>
                                <th>Net Payable</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Anil Verma</strong><br><small>EMP-7890</small></td>
                                <td>15 Feb 2025</td>
                                <td>₹0</td>
                                <td>₹45,000</td>
                                <td>₹12,000</td>
                                <td><strong>₹57,000</strong></td>
                                <td><span class="badge-pending">Pending Verification</span></td>
                                <td>
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Kavita Iyer</strong><br><small>EMP-8901</small></td>
                                <td>20 Feb 2025</td>
                                <td>₹15,000</td>
                                <td>₹30,000</td>
                                <td>₹8,000</td>
                                <td><strong>₹23,000</strong></td>
                                <td><span class="badge-approved">Approved</span></td>
                                <td>
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-money-bill-wave"></i> Process
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- DOCUMENTATION TAB -->
            <div id="documentation" class="tab-pane fade">
                <div class="section-title">
                    <i class="fas fa-file-alt"></i>
                    Document Generation & Management
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>LWD</th>
                                <th>Acceptance Letter</th>
                                <th>Experience Letter</th>
                                <th>Relieving Letter</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Deepak Joshi</strong><br><small>EMP-5678</small></td>
                                <td>10 Feb 2025</td>
                                <td><span class="badge-approved">Issued</span></td>
                                <td><span class="badge-pending">Pending</span></td>
                                <td><span class="badge-pending">Pending</span></td>
                                <td>
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-file-pdf"></i> Generate
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Manish Gupta</strong><br><small>EMP-6789</small></td>
                                <td>28 Feb 2025</td>
                                <td><span class="badge-approved">Issued</span></td>
                                <td><span class="badge-approved">Issued</span></td>
                                <td><span class="badge-approved">Issued</span></td>
                                <td>
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-download"></i> Download
                                    </button>
                                    <button class="btn btn-info btn-sm">
                                        <i class="fas fa-envelope"></i> Email
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- INITIATE EXIT TAB -->
            <div id="initiate-exit" class="tab-pane fade">
                <div class="section-title">
                    <i class="fas fa-user-times"></i>
                    Initiate Exit (Admin Only)
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card" style="border-left: 5px solid #dc3545; margin-bottom: 20px;">
                            <div class="card-body">
                                <h5><i class="fas fa-ban"></i> Termination</h5>
                                <p class="text-muted">Initiate termination process for an employee</p>
                                <button class="btn btn-danger">
                                    <i class="fas fa-user-times"></i> Initiate Termination
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card" style="border-left: 5px solid #6c757d; margin-bottom: 20px;">
                            <div class="card-body">
                                <h5><i class="fas fa-chair"></i> Retirement</h5>
                                <p class="text-muted">Process retirement for an employee</p>
                                <button class="btn" style="background: #6c757d; color: #fff;">
                                    <i class="fas fa-user-clock"></i> Process Retirement
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card" style="border-left: 5px solid #343a40; margin-bottom: 20px;">
                            <div class="card-body">
                                <h5><i class="fas fa-cross"></i> Demise</h5>
                                <p class="text-muted">Handle demise case formalities</p>
                                <button class="btn" style="background: #343a40; color: #fff;">
                                    <i class="fas fa-heartbeat"></i> Process Demise Case
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card" style="border-left: 5px solid #17a2b8; margin-bottom: 20px;">
                            <div class="card-body">
                                <h5><i class="fas fa-bell"></i> Retirement Alert (58 years)</h5>
                                <p class="text-muted">Send pre-retirement notification (2 years before)</p>
                                <button class="btn btn-info">
                                    <i class="fas fa-paper-plane"></i> Send Notification
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REPORTS TAB -->
            <div id="reports" class="tab-pane fade">
                <div class="section-title">
                    <i class="fas fa-chart-pie"></i>
                    Exit Analytics & Reports
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card" style="border-left: 5px solid #ab2732;">
                            <div class="card-body text-center">
                                <h3 style="color: #ab2732; font-weight: 800;">12.5%</h3>
                                <p class="text-muted">Attrition Rate (This Month)</p>
                                <button class="btn btn-sm btn-primary">View Details</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card" style="border-left: 5px solid #28a745;">
                            <div class="card-body text-center">
                                <h3 style="color: #28a745; font-weight: 800;">65</h3>
                                <p class="text-muted">Total Exits (This Quarter)</p>
                                <button class="btn btn-sm btn-success">Download Report</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card" style="border-left: 5px solid #ffc107;">
                            <div class="card-body text-center">
                                <h3 style="color: #ffc107; font-weight: 800;">4.2</h3>
                                <p class="text-muted">Avg Exit Interview Rating</p>
                                <button class="btn btn-sm btn-warning">View Feedback</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h6><i class="fas fa-chart-bar"></i> Export Reports</h6>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-outline-primary">
                                        <i class="fas fa-file-excel"></i> Exit Summary (Excel)
                                    </button>
                                    <button class="btn btn-outline-success">
                                        <i class="fas fa-file-pdf"></i> Monthly Report (PDF)
                                    </button>
                                    <button class="btn btn-outline-info">
                                        <i class="fas fa-chart-line"></i> Trends Analysis
                                    </button>
                                    <button class="btn btn-outline-warning">
                                        <i class="fas fa-comments"></i> Exit Interview Summary
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>