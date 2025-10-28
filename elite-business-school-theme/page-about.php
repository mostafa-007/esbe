<?php
/**
 * Template Name: About Page
 * Template for displaying About Us page
 *
 * @package Elite_Business_School
 */

get_header();
?>

<!-- About Hero -->
<section class="page-hero">
    <div class="container text-center">
        <h1><?php _e('About Us', 'elite-business-school'); ?></h1>
        <p class="lead"><?php _e('Shaping the future of business leadership in the MENA region', 'elite-business-school'); ?></p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section">
    <div class="container">
        <div class="mission-vision-grid">
            <div class="mission-box">
                <h2><?php _e('Our Mission', 'elite-business-school'); ?></h2>
                <p><?php _e('To empower executives and business leaders with world-class education that combines academic excellence with practical business acumen, fostering innovation and driving organizational transformation across the MENA region.', 'elite-business-school'); ?></p>
            </div>
            
            <div class="vision-box">
                <h2><?php _e('Our Vision', 'elite-business-school'); ?></h2>
                <p><?php _e('To be the premier destination for executive education in the Middle East and North Africa, recognized globally for developing transformational leaders who shape the future of business.', 'elite-business-school'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="section bg-beige">
    <div class="container-narrow">
        <h2 class="text-center"><?php _e('Our Story', 'elite-business-school'); ?></h2>
        <p class="lead text-center"><?php _e('Founded with a vision to transform executive education in the MENA region', 'elite-business-school'); ?></p>
        
        <div class="story-content">
            <p><?php _e('For over 15 years, our business school has been at the forefront of executive education in the Middle East and North Africa. We began with a simple yet powerful vision: to create a world-class educational institution that addresses the unique challenges and opportunities facing business leaders in our region.', 'elite-business-school'); ?></p>
            
            <p><?php _e('Today, we are proud to serve a community of over 5,000 alumni from leading organizations across the MENA region. Our programs combine rigorous academic frameworks with practical, real-world applications, taught by renowned faculty who bring decades of experience from both academia and industry.', 'elite-business-school'); ?></p>
            
            <p><?php _e('What sets us apart is our deep understanding of the regional business landscape, combined with global best practices and cutting-edge research. We don\'t just teach theory—we help leaders implement transformational change in their organizations.', 'elite-business-school'); ?></p>
        </div>
    </div>
</section>

<!-- Leadership Team -->
<section class="section">
    <div class="container">
        <h2 class="text-center"><?php _e('Leadership Team', 'elite-business-school'); ?></h2>
        <p class="lead text-center"><?php _e('Meet the visionaries behind our institution', 'elite-business-school'); ?></p>
        
        <div class="leadership-grid">
            <div class="leader-card card">
                <div class="card-content text-center">
                    <div class="leader-photo" style="width: 150px; height: 150px; margin: 0 auto 1.5rem; border-radius: 50%; background-color: var(--color-beige);"></div>
                    <h3><?php _e('Dr. Sarah Al-Rahman', 'elite-business-school'); ?></h3>
                    <p class="leader-title"><?php _e('Dean & CEO', 'elite-business-school'); ?></p>
                    <p><?php _e('Former McKinsey Partner with 20+ years of experience in strategy and executive education. PhD from Harvard Business School.', 'elite-business-school'); ?></p>
                </div>
            </div>
            
            <div class="leader-card card">
                <div class="card-content text-center">
                    <div class="leader-photo" style="width: 150px; height: 150px; margin: 0 auto 1.5rem; border-radius: 50%; background-color: var(--color-beige);"></div>
                    <h3><?php _e('Prof. Ahmed Hassan', 'elite-business-school'); ?></h3>
                    <p class="leader-title"><?php _e('Academic Director', 'elite-business-school'); ?></p>
                    <p><?php _e('Renowned scholar in organizational leadership with 100+ publications. Former professor at London Business School.', 'elite-business-school'); ?></p>
                </div>
            </div>
            
            <div class="leader-card card">
                <div class="card-content text-center">
                    <div class="leader-photo" style="width: 150px; height: 150px; margin: 0 auto 1.5rem; border-radius: 50%; background-color: var(--color-beige);"></div>
                    <h3><?php _e('Layla Mansour', 'elite-business-school'); ?></h3>
                    <p class="leader-title"><?php _e('Director of Programs', 'elite-business-school'); ?></p>
                    <p><?php _e('15 years in executive education design and delivery. MBA from INSEAD, specialized in experiential learning methodologies.', 'elite-business-school'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Accreditation & Partners -->
<section class="section bg-light-gray">
    <div class="container">
        <h2 class="text-center"><?php _e('Accreditation & Partnerships', 'elite-business-school'); ?></h2>
        <p class="lead text-center"><?php _e('Recognized globally for excellence in executive education', 'elite-business-school'); ?></p>
        
        <div class="accreditation-content">
            <h3><?php _e('Accreditations', 'elite-business-school'); ?></h3>
            <ul class="accreditation-list">
                <li><?php _e('AACSB International (Association to Advance Collegiate Schools of Business)', 'elite-business-school'); ?></li>
                <li><?php _e('EQUIS (European Quality Improvement System)', 'elite-business-school'); ?></li>
                <li><?php _e('Member of EFMD (European Foundation for Management Development)', 'elite-business-school'); ?></li>
                <li><?php _e('Accredited by the National Authority for Quality Assurance', 'elite-business-school'); ?></li>
            </ul>
            
            <h3 style="margin-top: 3rem;"><?php _e('Strategic Partners', 'elite-business-school'); ?></h3>
            <p><?php _e('We collaborate with leading global institutions and corporations to provide our participants with unparalleled access to cutting-edge research, best practices, and networking opportunities.', 'elite-business-school'); ?></p>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section text-center">
    <div class="container-narrow">
        <h2><?php _e('Join Our Community', 'elite-business-school'); ?></h2>
        <p class="lead"><?php _e('Become part of a prestigious network of leaders shaping the future of business in the MENA region.', 'elite-business-school'); ?></p>
        <div class="cta-buttons">
            <a href="<?php echo home_url('/programmes'); ?>" class="btn btn-primary btn-lg"><?php _e('Explore Programs', 'elite-business-school'); ?></a>
            <a href="<?php echo home_url('/contact'); ?>" class="btn btn-secondary btn-lg"><?php _e('Contact Us', 'elite-business-school'); ?></a>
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

.mission-vision-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 3rem;
}

.mission-box,
.vision-box {
    padding: 3rem;
    background-color: var(--color-white);
    border-radius: 8px;
    box-shadow: var(--shadow-md);
}

.mission-box h2 {
    color: var(--color-navy);
}

.vision-box h2 {
    color: var(--color-evergreen);
}

.story-content {
    margin-top: 2rem;
}

.leadership-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.leader-title {
    color: var(--color-evergreen);
    font-weight: 600;
    margin-bottom: 1rem;
}

.accreditation-content {
    max-width: 800px;
    margin: 3rem auto 0;
}

.accreditation-list {
    list-style: none;
    padding: 0;
}

.accreditation-list li {
    padding: 1rem 0;
    padding-left: 2rem;
    position: relative;
    border-bottom: 1px solid var(--color-beige);
}

.accreditation-list li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--color-evergreen);
    font-weight: bold;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .mission-vision-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: stretch;
    }
}
</style>

<?php
get_footer();
?>
