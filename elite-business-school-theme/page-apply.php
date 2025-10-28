<?php
/**
 * Template Name: Apply Page
 * Template for displaying Application page
 *
 * @package Elite_Business_School
 */

get_header();
?>

<!-- Apply Hero -->
<section class="page-hero">
    <div class="container text-center">
        <h1><?php _e('Apply Now', 'elite-business-school'); ?></h1>
        <p class="lead"><?php _e('Take the first step toward transforming your leadership journey', 'elite-business-school'); ?></p>
    </div>
</section>

<!-- Application Process -->
<section class="section bg-light-gray">
    <div class="container">
        <h2 class="text-center"><?php _e('Application Process', 'elite-business-school'); ?></h2>
        <div class="process-steps">
            <div class="process-step">
                <div class="step-number">1</div>
                <h3><?php _e('Submit Application', 'elite-business-school'); ?></h3>
                <p><?php _e('Complete the application form below with your details and program preferences.', 'elite-business-school'); ?></p>
            </div>
            
            <div class="process-step">
                <div class="step-number">2</div>
                <h3><?php _e('Application Review', 'elite-business-school'); ?></h3>
                <p><?php _e('Our admissions team reviews your application within 3-5 business days.', 'elite-business-school'); ?></p>
            </div>
            
            <div class="process-step">
                <div class="step-number">3</div>
                <h3><?php _e('Interview', 'elite-business-school'); ?></h3>
                <p><?php _e('Selected candidates are invited for a brief interview to discuss goals and fit.', 'elite-business-school'); ?></p>
            </div>
            
            <div class="process-step">
                <div class="step-number">4</div>
                <h3><?php _e('Admission Decision', 'elite-business-school'); ?></h3>
                <p><?php _e('Receive your admission decision and begin your enrollment process.', 'elite-business-school'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Application Form -->
<section class="section">
    <div class="container-narrow">
        <h2 class="text-center"><?php _e('Application Form', 'elite-business-school'); ?></h2>
        <p class="text-center lead"><?php _e('Fields marked with * are required', 'elite-business-school'); ?></p>
        
        <form id="applicationForm" class="application-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="application_form_submission">
            <?php wp_nonce_field('application_form_nonce', 'application_nonce'); ?>
            
            <!-- Personal Information -->
            <div class="form-section">
                <h3><?php _e('Personal Information', 'elite-business-school'); ?></h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="first_name"><?php _e('First Name', 'elite-business-school'); ?> *</label>
                        <input type="text" id="first_name" name="first_name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="last_name"><?php _e('Last Name', 'elite-business-school'); ?> *</label>
                        <input type="text" id="last_name" name="last_name" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="email"><?php _e('Email Address', 'elite-business-school'); ?> *</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="phone"><?php _e('Phone Number', 'elite-business-school'); ?> *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="nationality"><?php _e('Nationality', 'elite-business-school'); ?> *</label>
                    <input type="text" id="nationality" name="nationality" class="form-control" required>
                </div>
            </div>
            
            <!-- Professional Information -->
            <div class="form-section">
                <h3><?php _e('Professional Information', 'elite-business-school'); ?></h3>
                
                <div class="form-group">
                    <label class="form-label" for="current_position"><?php _e('Current Position/Title', 'elite-business-school'); ?> *</label>
                    <input type="text" id="current_position" name="current_position" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="company"><?php _e('Company/Organization', 'elite-business-school'); ?> *</label>
                    <input type="text" id="company" name="company" class="form-control" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="industry"><?php _e('Industry', 'elite-business-school'); ?> *</label>
                        <select id="industry" name="industry" class="form-control" required>
                            <option value=""><?php _e('Select industry', 'elite-business-school'); ?></option>
                            <option value="banking"><?php _e('Banking & Finance', 'elite-business-school'); ?></option>
                            <option value="consulting"><?php _e('Consulting', 'elite-business-school'); ?></option>
                            <option value="technology"><?php _e('Technology', 'elite-business-school'); ?></option>
                            <option value="healthcare"><?php _e('Healthcare', 'elite-business-school'); ?></option>
                            <option value="manufacturing"><?php _e('Manufacturing', 'elite-business-school'); ?></option>
                            <option value="retail"><?php _e('Retail & E-commerce', 'elite-business-school'); ?></option>
                            <option value="energy"><?php _e('Energy & Utilities', 'elite-business-school'); ?></option>
                            <option value="government"><?php _e('Government & Public Sector', 'elite-business-school'); ?></option>
                            <option value="other"><?php _e('Other', 'elite-business-school'); ?></option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="experience_years"><?php _e('Years of Professional Experience', 'elite-business-school'); ?> *</label>
                        <select id="experience_years" name="experience_years" class="form-control" required>
                            <option value=""><?php _e('Select range', 'elite-business-school'); ?></option>
                            <option value="3-5">3-5 <?php _e('years', 'elite-business-school'); ?></option>
                            <option value="6-10">6-10 <?php _e('years', 'elite-business-school'); ?></option>
                            <option value="11-15">11-15 <?php _e('years', 'elite-business-school'); ?></option>
                            <option value="16+">16+ <?php _e('years', 'elite-business-school'); ?></option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Educational Background -->
            <div class="form-section">
                <h3><?php _e('Educational Background', 'elite-business-school'); ?></h3>
                
                <div class="form-group">
                    <label class="form-label" for="highest_degree"><?php _e('Highest Degree Earned', 'elite-business-school'); ?> *</label>
                    <select id="highest_degree" name="highest_degree" class="form-control" required>
                        <option value=""><?php _e('Select degree', 'elite-business-school'); ?></option>
                        <option value="bachelor"><?php _e('Bachelor\'s Degree', 'elite-business-school'); ?></option>
                        <option value="master"><?php _e('Master\'s Degree', 'elite-business-school'); ?></option>
                        <option value="doctorate"><?php _e('Doctorate/PhD', 'elite-business-school'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="field_of_study"><?php _e('Field of Study', 'elite-business-school'); ?> *</label>
                    <input type="text" id="field_of_study" name="field_of_study" class="form-control" required>
                </div>
            </div>
            
            <!-- Program Selection -->
            <div class="form-section">
                <h3><?php _e('Program Selection', 'elite-business-school'); ?></h3>
                
                <div class="form-group">
                    <label class="form-label" for="program_interest"><?php _e('Program of Interest', 'elite-business-school'); ?> *</label>
                    <select id="program_interest" name="program_interest" class="form-control" required>
                        <option value=""><?php _e('Select a program', 'elite-business-school'); ?></option>
                        <?php
                        $programs = new WP_Query(array(
                            'post_type' => 'program',
                            'posts_per_page' => -1,
                            'orderby' => 'title',
                            'order' => 'ASC',
                        ));
                        
                        if ($programs->have_posts()):
                            while ($programs->have_posts()): $programs->the_post();
                                echo '<option value="' . get_the_ID() . '">' . get_the_title() . '</option>';
                            endwhile;
                            wp_reset_postdata();
                        else:
                            echo '<option value="track1-general">Track 1 - Executive Programs</option>';
                            echo '<option value="track2-general">Track 2 - Microcredentials</option>';
                            echo '<option value="track3-general">Track 3 - Corporate Training</option>';
                        endif;
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="start_preference"><?php _e('Preferred Start Date', 'elite-business-school'); ?> *</label>
                    <select id="start_preference" name="start_preference" class="form-control" required>
                        <option value=""><?php _e('Select start date', 'elite-business-school'); ?></option>
                        <option value="next-intake"><?php _e('Next Available Intake', 'elite-business-school'); ?></option>
                        <option value="3-months"><?php _e('Within 3 Months', 'elite-business-school'); ?></option>
                        <option value="6-months"><?php _e('Within 6 Months', 'elite-business-school'); ?></option>
                        <option value="flexible"><?php _e('Flexible', 'elite-business-school'); ?></option>
                    </select>
                </div>
            </div>
            
            <!-- Statement of Purpose -->
            <div class="form-section">
                <h3><?php _e('Statement of Purpose', 'elite-business-school'); ?></h3>
                
                <div class="form-group">
                    <label class="form-label" for="motivation"><?php _e('Why are you interested in this program? (250-500 words)', 'elite-business-school'); ?> *</label>
                    <textarea id="motivation" name="motivation" class="form-control" rows="6" required></textarea>
                    <p class="form-help"><?php _e('Tell us about your career goals and how this program will help you achieve them.', 'elite-business-school'); ?></p>
                </div>
            </div>
            
            <!-- Documents Upload -->
            <div class="form-section">
                <h3><?php _e('Supporting Documents', 'elite-business-school'); ?></h3>
                
                <div class="form-group">
                    <label class="form-label" for="resume"><?php _e('Resume/CV', 'elite-business-school'); ?> * (PDF, max 5MB)</label>
                    <input type="file" id="resume" name="resume" class="form-control" accept=".pdf" required>
                </div>
                
                <p class="form-help"><?php _e('Additional documents may be requested during the review process.', 'elite-business-school'); ?></p>
            </div>
            
            <!-- Consent & Submit -->
            <div class="form-section">
                <div class="checkbox-group">
                    <input type="checkbox" id="terms_consent" name="terms_consent" required>
                    <label for="terms_consent">
                        <?php _e('I confirm that all information provided is accurate and I agree to the terms and conditions. *', 'elite-business-school'); ?>
                    </label>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="marketing_consent" name="marketing_consent">
                    <label for="marketing_consent">
                        <?php _e('I agree to receive communications about programs, events, and news.', 'elite-business-school'); ?>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 2rem;">
                    <?php _e('Submit Application', 'elite-business-school'); ?>
                </button>
            </div>
        </form>
        
        <!-- Note for production -->
        <div style="margin-top: 2rem; padding: 1.5rem; background-color: var(--color-beige); border-radius: 8px;">
            <p style="margin: 0; font-size: 0.875rem; color: var(--color-text-light);">
                <?php _e('Note: This is a demo form. For production use, integrate with WPForms Pro or Gravity Forms to handle file uploads and send email notifications to the admissions team.', 'elite-business-school'); ?>
            </p>
        </div>
    </div>
</section>

<style>
.page-hero {
    background: linear-gradient(135deg, var(--color-navy) 0%, var(--color-powder-blue) 100%);
    color: var(--color-white);
    padding: 4rem 0;
}

.page-hero h1 {
    color: var(--color-white);
}

.page-hero .lead {
    color: rgba(255, 255, 255, 0.9);
}

.process-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.process-step {
    text-align: center;
    padding: 2rem;
    background-color: var(--color-white);
    border-radius: 8px;
    box-shadow: var(--shadow-sm);
}

.step-number {
    width: 60px;
    height: 60px;
    margin: 0 auto 1.5rem;
    background-color: var(--color-navy);
    color: var(--color-white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
}

.application-form {
    margin-top: 3rem;
}

.form-section {
    background-color: var(--color-white);
    padding: 2rem;
    border-radius: 8px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 2rem;
}

.form-section h3 {
    color: var(--color-navy);
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--color-beige);
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.form-help {
    font-size: 0.875rem;
    color: var(--color-text-light);
    margin-top: 0.5rem;
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
get_footer();
?>
