<?php
$page_title = 'Exit Interview';
$user_role = 'employee';
$user_name = isset($employee_name) ? $employee_name : 'Employee';
$this->load->view('templates/header');
?>

<style>
.rating-stars {
    font-size: 28px;
    color: #ddd;
    cursor: pointer;
}
.rating-stars .fa-star.active {
    color: #ffc107;
}
</style>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="ems-card" style="padding: 40px;">
            <h3 style="font-weight: 700; margin-bottom: 10px; color: #333;">
                <i class="fas fa-comments"></i> Exit Interview
            </h3>
            <p style="color: #666; margin-bottom: 30px;">
                Your feedback is valuable. Please share your honest experience to help us improve.
            </p>

            <form action="<?= base_url('ExitManagement/exit_interview'); ?>" method="POST" id="exitInterviewForm">
                
                <!-- Overall Experience -->
                <div class="card" style="border: none; background: #f8f9fa; padding: 25px; margin-bottom: 25px; border-radius: 12px;">
                    <h6 style="font-weight: 700; margin-bottom: 20px;">
                        <i class="fas fa-star"></i> Overall Experience
                    </h6>
                    
                    <label style="font-weight: 600;">How would you rate your overall experience? <span class="text-danger">*</span></label>
                    <div class="rating-stars" id="overallRating" data-rating="0">
                        <i class="far fa-star" data-value="1"></i>
                        <i class="far fa-star" data-value="2"></i>
                        <i class="far fa-star" data-value="3"></i>
                        <i class="far fa-star" data-value="4"></i>
                        <i class="far fa-star" data-value="5"></i>
                    </div>
                    <input type="hidden" name="overall_experience" id="overallExperienceValue" required>
                </div>

                <!-- Reason for Leaving -->
                <div class="card" style="border: none; background: #f8f9fa; padding: 25px; margin-bottom: 25px; border-radius: 12px;">
                    <h6 style="font-weight: 700; margin-bottom: 20px;">
                        <i class="fas fa-question-circle"></i> Reason for Leaving
                    </h6>
                    
                    <label style="font-weight: 600;">What motivated your decision to leave? (Select all that apply)</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check" style="margin: 10px 0;">
                                <input type="checkbox" class="form-check-input" name="reason[]" value="better_salary">
                                <label class="form-check-label">Better Salary/Benefits</label>
                            </div>
                            <div class="form-check" style="margin: 10px 0;">
                                <input type="checkbox" class="form-check-input" name="reason[]" value="career_growth">
                                <label class="form-check-label">Limited Career Growth</label>
                            </div>
                            <div class="form-check" style="margin: 10px 0;">
                                <input type="checkbox" class="form-check-input" name="reason[]" value="work_life_balance">
                                <label class="form-check-label">Work-Life Balance</label>
                            </div>
                            <div class="form-check" style="margin: 10px 0;">
                                <input type="checkbox" class="form-check-input" name="reason[]" value="management">
                                <label class="form-check-label">Management Issues</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check" style="margin: 10px 0;">
                                <input type="checkbox" class="form-check-input" name="reason[]" value="relocation">
                                <label class="form-check-label">Relocation</label>
                            </div>
                            <div class="form-check" style="margin: 10px 0;">
                                <input type="checkbox" class="form-check-input" name="reason[]" value="higher_studies">
                                <label class="form-check-label">Higher Studies</label>
                            </div>
                            <div class="form-check" style="margin: 10px 0;">
                                <input type="checkbox" class="form-check-input" name="reason[]" value="personal">
                                <label class="form-check-label">Personal Reasons</label>
                            </div>
                            <div class="form-check" style="margin: 10px 0;">
                                <input type="checkbox" class="form-check-input" name="reason[]" value="other">
                                <label class="form-check-label">Other</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Work Environment -->
                <div class="card" style="border: none; background: #f8f9fa; padding: 25px; margin-bottom: 25px; border-radius: 12px;">
                    <h6 style="font-weight: 700; margin-bottom: 20px;">
                        <i class="fas fa-building"></i> Work Environment & Culture
                    </h6>
                    
                    <label style="font-weight: 600;">How would you rate our work environment? <span class="text-danger">*</span></label>
                    <div class="rating-stars" id="environmentRating" data-rating="0">
                        <i class="far fa-star" data-value="1"></i>
                        <i class="far fa-star" data-value="2"></i>
                        <i class="far fa-star" data-value="3"></i>
                        <i class="far fa-star" data-value="4"></i>
                        <i class="far fa-star" data-value="5"></i>
                    </div>
                    <input type="hidden" name="work_environment" id="environmentRatingValue" required>
                </div>

                <!-- Management Rating -->
                <div class="card" style="border: none; background: #f8f9fa; padding: 25px; margin-bottom: 25px; border-radius: 12px;">
                    <h6 style="font-weight: 700; margin-bottom: 20px;">
                        <i class="fas fa-users-cog"></i> Management & Leadership
                    </h6>
                    
                    <label style="font-weight: 600;">How would you rate your reporting manager? <span class="text-danger">*</span></label>
                    <div class="rating-stars" id="managementRating" data-rating="0">
                        <i class="far fa-star" data-value="1"></i>
                        <i class="far fa-star" data-value="2"></i>
                        <i class="far fa-star" data-value="3"></i>
                        <i class="far fa-star" data-value="4"></i>
                        <i class="far fa-star" data-value="5"></i>
                    </div>
                    <input type="hidden" name="management_rating" id="managementRatingValue" required>
                </div>

                <!-- Growth Opportunities -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-chart-line"></i> Growth & Learning Opportunities <span class="text-danger">*</span>
                    </label>
                    <textarea name="growth_opportunities" class="form-control" rows="3" required placeholder="How satisfied were you with career growth and learning opportunities?" style="border-radius: 10px; padding: 12px;"></textarea>
                </div>

                <!-- Would Recommend -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-thumbs-up"></i> Would you recommend our company to others? <span class="text-danger">*</span>
                    </label>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="would_recommend" value="yes" id="recYes" required>
                                <label class="form-check-label" for="recYes">
                                    <i class="fas fa-check-circle text-success"></i> Yes, Definitely
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="would_recommend" value="maybe" id="recMaybe" required>
                                <label class="form-check-label" for="recMaybe">
                                    <i class="fas fa-question-circle text-warning"></i> Maybe
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="would_recommend" value="no" id="recNo" required>
                                <label class="form-check-label" for="recNo">
                                    <i class="fas fa-times-circle text-danger"></i> No
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Suggestions for Improvement -->
                <div class="form-group">
                    <label style="font-weight: 600;">
                        <i class="fas fa-lightbulb"></i> Suggestions for Improvement
                    </label>
                    <textarea name="suggestions" class="form-control" rows="4" placeholder="What could we have done better? Your suggestions are valuable for us." style="border-radius: 10px; padding: 12px;"></textarea>
                </div>

                <!-- Confidentiality Note -->
                <div class="alert" style="background: linear-gradient(135deg, #d1ecf1, #bee5eb); border-left: 5px solid #17a2b8; margin: 25px 0;">
                    <i class="fas fa-lock"></i> <strong>Confidential:</strong> Your responses will be kept confidential and used only for improvement purposes.
                </div>

                <!-- Buttons -->
                <div class="text-center" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-lg" style="background: linear-gradient(135deg, #ab2732, #e0525e); color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px; min-width: 200px;">
                        <i class="fas fa-check"></i> Submit Interview
                    </button>
                    <a href="<?= base_url('ExitManagement/employee_dashboard'); ?>" class="btn btn-lg" style="background: #6c757d; color: #fff; border: none; padding: 12px 40px; font-weight: 600; border-radius: 10px; min-width: 200px; margin-left: 10px;">
                        <i class="fas fa-times"></i> Skip for Now
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
// Rating Stars Functionality
document.querySelectorAll('.rating-stars').forEach(function(ratingDiv) {
    const stars = ratingDiv.querySelectorAll('.fa-star');
    const hiddenInput = document.getElementById(ratingDiv.id + 'Value');
    
    stars.forEach(function(star) {
        star.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            hiddenInput.value = value;
            
            // Reset all stars
            stars.forEach(s => {
                s.classList.remove('fas', 'active');
                s.classList.add('far');
            });
            
            // Fill stars up to clicked one
            for (let i = 0; i < value; i++) {
                stars[i].classList.remove('far');
                stars[i].classList.add('fas', 'active');
            }
        });
    });
});

// Form Validation
document.getElementById('exitInterviewForm').addEventListener('submit', function(e) {
    const ratings = ['overallExperienceValue', 'environmentRatingValue', 'managementRatingValue'];
    let allRated = true;
    
    ratings.forEach(function(id) {
        if (!document.getElementById(id).value) {
            allRated = false;
        }
    });
    
    if (!allRated) {
        e.preventDefault();
        alert('Please provide all star ratings before submitting');
        return false;
    }
});
</script>

<?php $this->load->view('templates/footer'); ?>