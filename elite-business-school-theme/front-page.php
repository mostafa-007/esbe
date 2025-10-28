<?php
/**
 * Template Name: Home Page
 * The template for displaying the front page
 *
 * @package Elite_Business_School
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="fade-in"><?php echo get_theme_mod('hero_title', __('Transform Your Leadership Journey', 'elite-business-school')); ?></h1>
            <p class="fade-in"><?php echo get_theme_mod('hero_subtitle', __('Executive education programs designed for visionary leaders who shape the future of business in the MENA region and beyond.', 'elite-business-school')); ?></p>
            <div class="hero-buttons fade-in">
                <a href="<?php echo home_url('/apply'); ?>" class="btn btn-primary btn-lg"><?php _e('Apply Now', 'elite-business-school'); ?></a>
                <a href="<?php echo home_url('/programmes'); ?>" class="btn btn-outline btn-lg"><?php _e('Explore Programs', 'elite-business-school'); ?></a>
            </div>
        </div>
    </div>
</section>

<!-- About Snapshot -->
<section class="section bg-light-gray">
    <div class="container-narrow text-center">
        <h2><?php _e('Leading Executive Education in the MENA Region', 'elite-business-school'); ?></h2>
        <p class="lead">
            <?php _e('We empower middle managers to board-level executives with world-class programs that combine rigorous academic excellence with practical business acumen. Our elite education ecosystem is designed to accelerate careers and transform organizations.', 'elite-business-school'); ?>
        </p>
        <div class="stats-grid">
            <div class="stat-item">
                <h3 class="stat-number">15+</h3>
                <p><?php _e('Years of Excellence', 'elite-business-school'); ?></p>
            </div>
            <div class="stat-item">
                <h3 class="stat-number">5,000+</h3>
                <p><?php _e('Alumni Network', 'elite-business-school'); ?></p>
            </div>
            <div class="stat-item">
                <h3 class="stat-number">95%</h3>
                <p><?php _e('Career Advancement', 'elite-business-school'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Program Tracks Highlights -->
<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <h2><?php _e('Our Program Tracks', 'elite-business-school'); ?></h2>
            <p class="lead"><?php _e('Choose your path to leadership excellence', 'elite-business-school'); ?></p>
        </div>

        <div class="tracks-grid">
            <!-- Track 1 -->
            <div class="track-card card">
                <div class="card-content">
                    <span class="program-track-badge track-1"><?php _e('Track 1', 'elite-business-school'); ?></span>
                    <h3><?php _e('Executive Programs', 'elite-business-school'); ?></h3>
                    <p><?php _e('Comprehensive leadership programs designed for senior executives across four specialized lines: Strategy, Finance, Innovation, and Operations Excellence.', 'elite-business-school'); ?></p>
                    <a href="<?php echo home_url('/programmes#track-1'); ?>" class="btn btn-primary"><?php _e('Explore Track 1', 'elite-business-school'); ?></a>
                </div>
            </div>

            <!-- Track 2 -->
            <div class="track-card card">
                <div class="card-content">
                    <span class="program-track-badge track-2"><?php _e('Track 2', 'elite-business-school'); ?></span>
                    <h3><?php _e('Microcredentials', 'elite-business-school'); ?></h3>
                    <p><?php _e('Focused, short-form programs that deliver immediate impact. Perfect for busy executives who need targeted skills development in specific areas.', 'elite-business-school'); ?></p>
                    <a href="<?php echo home_url('/programmes#track-2'); ?>" class="btn btn-primary"><?php _e('Explore Track 2', 'elite-business-school'); ?></a>
                </div>
            </div>

            <!-- Track 3 -->
            <div class="track-card card">
                <div class="card-content">
                    <span class="program-track-badge track-3"><?php _e('Track 3', 'elite-business-school'); ?></span>
                    <h3><?php _e('Corporate Training Journey', 'elite-business-school'); ?></h3>
                    <p><?php _e('Customized organizational transformation programs. We partner with your company to develop tailored learning solutions that drive business results.', 'elite-business-school'); ?></p>
                    <a href="<?php echo home_url('/programmes#track-3'); ?>" class="btn btn-primary"><?php _e('Explore Track 3', 'elite-business-school'); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section bg-beige">
    <div class="container">
        <div class="text-center mb-4">
            <h2><?php _e('Why Choose Us', 'elite-business-school'); ?></h2>
        </div>

        <div class="why-choose-grid">
            <div class="why-item">
                <h4><?php _e('World-Class Faculty', 'elite-business-school'); ?></h4>
                <p><?php _e('Learn from renowned professors and industry leaders who bring decades of experience and cutting-edge insights.', 'elite-business-school'); ?></p>
            </div>

            <div class="why-item">
                <h4><?php _e('Regional Expertise', 'elite-business-school'); ?></h4>
                <p><?php _e('Deep understanding of MENA business landscape combined with global best practices.', 'elite-business-school'); ?></p>
            </div>

            <div class="why-item">
                <h4><?php _e('Proven Impact', 'elite-business-school'); ?></h4>
                <p><?php _e('95% of our graduates report career advancement within 12 months of program completion.', 'elite-business-school'); ?></p>
            </div>

            <div class="why-item">
                <h4><?php _e('Elite Network', 'elite-business-school'); ?></h4>
                <p><?php _e('Join a prestigious community of 5,000+ senior executives from leading organizations.', 'elite-business-school'); ?></p>
            </div>

            <div class="why-item">
                <h4><?php _e('Flexible Learning', 'elite-business-school'); ?></h4>
                <p><?php _e('Hybrid and online options designed for busy executives, without compromising quality.', 'elite-business-school'); ?></p>
            </div>

            <div class="why-item">
                <h4><?php _e('Lifetime Access', 'elite-business-school'); ?></h4>
                <p><?php _e('Continued learning resources and network access long after program completion.', 'elite-business-school'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section">
    <div class="container-narrow">
        <div class="text-center mb-4">
            <h2><?php _e('What Our Alumni Say', 'elite-business-school'); ?></h2>
        </div>

        <div class="testimonials-slider">
            <div class="testimonial">
                <p class="testimonial-text">"This program transformed not just my career, but my entire approach to leadership. The insights I gained have been invaluable in navigating complex business challenges."</p>
                <div class="testimonial-author">
                    <div class="testimonial-info">
                        <h4>Sarah Al-Mansouri</h4>
                        <p>CEO, Tech Solutions MENA</p>
                    </div>
                </div>
            </div>

            <div class="testimonial">
                <p class="testimonial-text">"The perfect blend of academic rigor and practical application. The faculty and network connections alone made this worth every investment."</p>
                <div class="testimonial-author">
                    <div class="testimonial-info">
                        <h4>Ahmed Hassan</h4>
                        <p>CFO, National Bank Group</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-light-gray text-center">
    <div class="container-narrow">
        <h2><?php _e('Ready to Transform Your Leadership?', 'elite-business-school'); ?></h2>
        <p class="lead"><?php _e('Join the next generation of business leaders shaping the future of the MENA region.', 'elite-business-school'); ?></p>
        <div class="cta-buttons">
            <a href="<?php echo home_url('/apply'); ?>" class="btn btn-primary btn-lg"><?php _e('Apply Now', 'elite-business-school'); ?></a>
            <a href="<?php echo home_url('/contact'); ?>" class="btn btn-secondary btn-lg"><?php _e('Contact Us', 'elite-business-school'); ?></a>
        </div>
    </div>
</section>

<style>
.hero-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 3rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 3rem;
    color: var(--color-navy);
    margin-bottom: 0.5rem;
}

.tracks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.track-card {
    height: 100%;
}

.why-choose-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
}

.why-item {
    text-align: center;
    padding: 2rem;
}

.why-item h4 {
    color: var(--color-evergreen);
    margin-bottom: 1rem;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .hero-buttons,
    .cta-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
}
</style>

<?php
get_footer();
?>
