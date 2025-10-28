<?php
/**
 * Template Name: Contact Page
 * Template for displaying Contact page
 *
 * @package Elite_Business_School
 */

get_header();
?>

<!-- Contact Hero -->
<section class="page-hero">
    <div class="container text-center">
        <h1><?php _e('Contact Us', 'elite-business-school'); ?></h1>
        <p class="lead"><?php _e('We\'re here to answer your questions and help you take the next step in your leadership journey', 'elite-business-school'); ?></p>
    </div>
</section>

<!-- Contact Content -->
<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Form -->
            <div class="contact-form-section">
                <h2><?php _e('Send Us a Message', 'elite-business-school'); ?></h2>
                <p><?php _e('Fill out the form below and our team will get back to you within 24 hours.', 'elite-business-school'); ?></p>
                
                <form id="contactForm" class="contact-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                    <input type="hidden" name="action" value="contact_form_submission">
                    <?php wp_nonce_field('contact_form_nonce', 'contact_nonce'); ?>
                    
                    <div class="form-group">
                        <label class="form-label" for="contact_name"><?php _e('Full Name', 'elite-business-school'); ?> *</label>
                        <input type="text" id="contact_name" name="contact_name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="contact_email"><?php _e('Email Address', 'elite-business-school'); ?> *</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="contact_phone"><?php _e('Phone Number', 'elite-business-school'); ?></label>
                        <input type="tel" id="contact_phone" name="contact_phone" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="contact_subject"><?php _e('Subject', 'elite-business-school'); ?> *</label>
                        <select id="contact_subject" name="contact_subject" class="form-control" required>
                            <option value=""><?php _e('Select a subject', 'elite-business-school'); ?></option>
                            <option value="program-inquiry"><?php _e('Program Inquiry', 'elite-business-school'); ?></option>
                            <option value="admission"><?php _e('Admission Questions', 'elite-business-school'); ?></option>
                            <option value="partnership"><?php _e('Corporate Partnership', 'elite-business-school'); ?></option>
                            <option value="other"><?php _e('Other', 'elite-business-school'); ?></option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="contact_message"><?php _e('Message', 'elite-business-school'); ?> *</label>
                        <textarea id="contact_message" name="contact_message" class="form-control" rows="6" required></textarea>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="contact_consent" name="contact_consent" required>
                        <label for="contact_consent">
                            <?php _e('I agree to be contacted by the school regarding my inquiry. *', 'elite-business-school'); ?>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;">
                        <?php _e('Send Message', 'elite-business-school'); ?>
                    </button>
                </form>
                
                <!-- Note: For production, integrate with WPForms or Contact Form 7 -->
                <p style="margin-top: 2rem; font-size: 0.875rem; color: var(--color-text-light);">
                    <?php _e('Note: To activate form submission, please install WPForms or Contact Form 7 plugin and replace this form with a shortcode.', 'elite-business-school'); ?>
                </p>
            </div>
            
            <!-- Contact Information -->
            <div class="contact-info-section">
                <h2><?php _e('Get In Touch', 'elite-business-school'); ?></h2>
                
                <div class="contact-info-box">
                    <h3><?php _e('Main Office', 'elite-business-school'); ?></h3>
                    
                    <?php if (get_theme_mod('contact_address')): ?>
                        <div class="info-item">
                            <strong><?php _e('Address', 'elite-business-school'); ?></strong>
                            <p><?php echo nl2br(esc_html(get_theme_mod('contact_address'))); ?></p>
                        </div>
                    <?php else: ?>
                        <div class="info-item">
                            <strong><?php _e('Address', 'elite-business-school'); ?></strong>
                            <p>123 Business District<br>Cairo, Egypt</p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('contact_phone')): ?>
                        <div class="info-item">
                            <strong><?php _e('Phone', 'elite-business-school'); ?></strong>
                            <p><a href="tel:<?php echo esc_attr(get_theme_mod('contact_phone')); ?>"><?php echo esc_html(get_theme_mod('contact_phone')); ?></a></p>
                        </div>
                    <?php else: ?>
                        <div class="info-item">
                            <strong><?php _e('Phone', 'elite-business-school'); ?></strong>
                            <p><a href="tel:+201234567890">+20 123 456 7890</a></p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('contact_email')): ?>
                        <div class="info-item">
                            <strong><?php _e('Email', 'elite-business-school'); ?></strong>
                            <p><a href="mailto:<?php echo esc_attr(get_theme_mod('contact_email')); ?>"><?php echo esc_html(get_theme_mod('contact_email')); ?></a></p>
                        </div>
                    <?php else: ?>
                        <div class="info-item">
                            <strong><?php _e('Email', 'elite-business-school'); ?></strong>
                            <p><a href="mailto:info@eliteschool.edu">info@eliteschool.edu</a></p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="contact-info-box">
                    <h3><?php _e('Office Hours', 'elite-business-school'); ?></h3>
                    <div class="info-item">
                        <strong><?php _e('Sunday - Thursday', 'elite-business-school'); ?></strong>
                        <p>9:00 AM - 5:00 PM</p>
                    </div>
                    <div class="info-item">
                        <strong><?php _e('Friday - Saturday', 'elite-business-school'); ?></strong>
                        <p><?php _e('Closed', 'elite-business-school'); ?></p>
                    </div>
                </div>
                
                <div class="contact-info-box">
                    <h3><?php _e('Admissions Team', 'elite-business-school'); ?></h3>
                    <p><?php _e('For program-specific questions:', 'elite-business-school'); ?></p>
                    <p><a href="mailto:admissions@eliteschool.edu">admissions@eliteschool.edu</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="section bg-light-gray">
    <div class="container">
        <h2 class="text-center"><?php _e('Visit Us', 'elite-business-school'); ?></h2>
        <div class="map-container" style="margin-top: 2rem;">
            <!-- Replace with actual Google Maps embed -->
            <div style="width: 100%; height: 450px; background-color: var(--color-beige); display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                <p style="color: var(--color-text-light);"><?php _e('Google Maps will be embedded here', 'elite-business-school'); ?></p>
            </div>
            <!-- Example Google Maps Embed Code:
            <iframe 
                src="https://www.google.com/maps/embed?pb=YOUR_EMBED_CODE" 
                width="100%" 
                height="450" 
                style="border:0; border-radius: 8px;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
            -->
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

.contact-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 4rem;
}

.contact-form-section h2,
.contact-info-section h2 {
    margin-bottom: 1rem;
}

.contact-info-box {
    background-color: var(--color-white);
    padding: 2rem;
    border-radius: 8px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 2rem;
}

.contact-info-box h3 {
    color: var(--color-navy);
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--color-beige);
}

.info-item {
    margin-bottom: 1.5rem;
}

.info-item:last-child {
    margin-bottom: 0;
}

.info-item strong {
    display: block;
    color: var(--color-powder-blue);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.5rem;
}

.info-item p {
    margin: 0;
}

.info-item a {
    color: var(--color-navy);
    font-weight: 600;
}

.info-item a:hover {
    color: var(--color-evergreen);
}

@media (max-width: 1024px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 3rem;
    }
}
</style>

<?php
get_footer();
?>
