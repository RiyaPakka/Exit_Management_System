<?php
$page_title = 'Exit Process Flow';
$user_role = isset($user_role) ? $user_role : 'employee';
$user_name = isset($user_name) ? $user_name : 'User';
$this->load->view('templates/header');
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="ems-card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 20px; color: #333;">
                <i class="fas fa-route"></i> Complete Exit Process Flow
            </h3>

            <div class="timeline-vertical" style="padding: 30px 0;">
                <!-- Step 1 -->
                <div class="timeline-step completed">
                    <div class="timeline-marker"><i class="fas fa-check"></i></div>
                    <div class="timeline-content">
                        <div class="timeline-title">1. Resignation Submitted</div>
                        <div class="timeline-desc">Employee submits resignation through portal</div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="timeline-step">
                    <div class="timeline-marker">2</div>
                    <div class="timeline-content">
                        <div class="timeline-title">2. Manager Calibration</div>
                        <div class="timeline-desc">Discussion with manager regarding resignation</div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="timeline-step">
                    <div class="timeline-marker">3</div>
                    <div class="timeline-content">
                        <div class="timeline-title">3. Acceptance & LWD Confirmation</div>
                        <div class="timeline-desc">Manager approves and confirms last working day</div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="timeline-step">
                    <div class="timeline-marker">4</div>
                    <div class="timeline-content">
                        <div class="timeline-title">4. Exit Interview & Handover</div>
                        <div class="timeline-desc">Complete exit interview form and submit handover documents</div>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="timeline-step">
                    <div class="timeline-marker">5</div>
                    <div class="timeline-content">
                        <div class="timeline-title">5. NOC Clearance (Email Based)</div>
                        <div class="timeline-desc">IT, Admin, Finance, HR clearance via email approval</div>
                    </div>
                </div>

                <!-- Step 6 -->
                <div class="timeline-step">
                    <div class="timeline-marker">6</div>
                    <div class="timeline-content">
                        <div class="timeline-title">6. F&F Verification & Processing</div>
                        <div class="timeline-desc">Full & Final settlement calculation and approval</div>
                    </div>
                </div>

                <!-- Step 7 -->
                <div class="timeline-step">
                    <div class="timeline-marker">7</div>
                    <div class="timeline-content">
                        <div class="timeline-title">7. Document Generation</div>
                        <div class="timeline-desc">Experience letter, Relieving letter, NOC certificate</div>
                    </div>
                </div>
            </div>

            <div class="text-center" style="margin-top: 30px;">
                <a href="<?= base_url('ExitManagement'); ?>" class="btn btn-lg" style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px;">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<style>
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
    background: #e0e0e0;
    color: #999;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
}

.timeline-step.completed .timeline-marker {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: #fff;
}

.timeline-content {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    border-left: 4px solid #ddd;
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
}
</style>

<?php $this->load->view('templates/footer'); ?>