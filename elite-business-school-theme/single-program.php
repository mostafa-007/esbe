<?php
/**
 * Template for displaying single program
 *
 * @package Elite_Business_School
 */

get_header();

while (have_posts()): the_post();
    $duration = get_post_meta(get_the_ID(), '_program_duration', true);
    $format = get_post_meta(get_the_ID(), '_program_format', true);
    $outcomes = get_post_meta(get_the_ID(), '_program_outcomes', true);
    $price = get_post_meta(get_the_ID(), '_program_price', true);
    $start_date = get_post_meta(get_the_ID(), '_program_start_date', true);
    $brochure_url = get_post_meta(get_the_ID(), '_program_brochure_url', true);
    
    $tracks = get_the_terms(get_the_ID(), 'program_track');
    $lines = get_the_terms(get_the_ID(), 'program_line');
?>

<article id="program-<?php the_ID(); ?>" <?php post_class('single-program-article'); ?>>
    <!-- Program Hero -->
    <section class="program-hero">
        <div class="container">
            <?php if ($tracks && !is_wp_error($tracks)): ?>
                <span class="program-track-badge <?php echo esc_attr($tracks[0]->slug); ?>">
                    <?php echo esc_html($tracks[0]->name); ?>
                </span>
            <?php endif; ?>
            
            <h1 class="program-title"><?php the_title(); ?></h1>
            
            <?php if (has_excerpt()): ?>
                <p class="lead"><?php echo get_the_excerpt(); ?></p>
            <?php endif; ?>
            
            <div class="program-meta-hero">
                <?php if ($duration): ?>
                    <div class="meta-hero-item">
                        <strong><?php _e('Duration', 'elite-business-school'); ?></strong>
                        <span><?php echo esc_html($duration); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($format): ?>
                    <div class="meta-hero-item">
                        <strong><?php _e('Format', 'elite-business-school'); ?></strong>
                        <span><?php echo esc_html(ucfirst($format)); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($price): ?>
                    <div class="meta-hero-item">
                        <strong><?php _e('Investment', 'elite-business-school'); ?></strong>
                        <span><?php echo esc_html($price); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($start_date): ?>
                    <div class="meta-hero-item">
                        <strong><?php _e('Next Start', 'elite-business-school'); ?></strong>
                        <span><?php echo date('F Y', strtotime($start_date)); ?></span>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="program-hero-actions">
                <a href="<?php echo home_url('/apply'); ?>?program=<?php echo get_the_ID(); ?>" class="btn btn-primary btn-lg">
                    <?php _e('Apply Now', 'elite-business-school'); ?>
                </a>
                <?php if ($brochure_url): ?>
                    <button class="btn btn-secondary btn-lg download-brochure" data-program-id="<?php echo get_the_ID(); ?>" data-program-title="<?php echo esc_attr(get_the_title()); ?>">
                        <?php _e('Download Brochure', 'elite-business-school'); ?>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Program Content -->
    <section class="section">
        <div class="container">
            <div class="program-content-grid">
                <div class="program-main-content">
                    <?php if (has_post_thumbnail()): ?>
                        <div class="program-featured-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="program-description">
                        <h2><?php _e('Program Overview', 'elite-business-school'); ?></h2>
                        <?php the_content(); ?>
                    </div>
                    
                    <?php if ($outcomes): ?>
                        <div class="program-outcomes">
                            <h2><?php _e('Key Learning Outcomes', 'elite-business-school'); ?></h2>
                            <?php
                            $outcomes_list = explode("\n", $outcomes);
                            if (!empty($outcomes_list)):
                            ?>
                                <ul class="outcomes-list">
                                    <?php foreach ($outcomes_list as $outcome):
                                        $outcome = trim($outcome);
                                        if (!empty($outcome)):
                                    ?>
                                        <li><?php echo esc_html($outcome); ?></li>
                                    <?php
                                        endif;
                                    endforeach;
                                    ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <aside class="program-sidebar">
                    <div class="program-info-card card">
                        <div class="card-content">
                            <h3><?php _e('Program Information', 'elite-business-school'); ?></h3>
                            
                            <?php if ($tracks && !is_wp_error($tracks)): ?>
                                <div class="info-item">
                                    <strong><?php _e('Track:', 'elite-business-school'); ?></strong>
                                    <span><?php echo esc_html($tracks[0]->name); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($lines && !is_wp_error($lines)): ?>
                                <div class="info-item">
                                    <strong><?php _e('Line:', 'elite-business-school'); ?></strong>
                                    <span><?php echo esc_html($lines[0]->name); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($duration): ?>
                                <div class="info-item">
                                    <strong><?php _e('Duration:', 'elite-business-school'); ?></strong>
                                    <span><?php echo esc_html($duration); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($format): ?>
                                <div class="info-item">
                                    <strong><?php _e('Format:', 'elite-business-school'); ?></strong>
                                    <span><?php echo esc_html(ucfirst($format)); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($price): ?>
                                <div class="info-item">
                                    <strong><?php _e('Investment:', 'elite-business-school'); ?></strong>
                                    <span><?php echo esc_html($price); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($start_date): ?>
                                <div class="info-item">
                                    <strong><?php _e('Next Start:', 'elite-business-school'); ?></strong>
                                    <span><?php echo date('F j, Y', strtotime($start_date)); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="sidebar-actions">
                                <a href="<?php echo home_url('/apply'); ?>?program=<?php echo get_the_ID(); ?>" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">
                                    <?php _e('Apply Now', 'elite-business-school'); ?>
                                </a>
                                <a href="<?php echo home_url('/contact'); ?>" class="btn btn-outline" style="width: 100%;">
                                    <?php _e('Contact Us', 'elite-business-school'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="help-card card">
                        <div class="card-content">
                            <h4><?php _e('Need Help?', 'elite-business-school'); ?></h4>
                            <p><?php _e('Our admissions team is here to answer your questions.', 'elite-business-school'); ?></p>
                            <?php if (get_theme_mod('contact_phone')): ?>
                                <p><strong><?php _e('Phone:', 'elite-business-school'); ?></strong><br>
                                <a href="tel:<?php echo esc_attr(get_theme_mod('contact_phone')); ?>"><?php echo esc_html(get_theme_mod('contact_phone')); ?></a></p>
                            <?php endif; ?>
                            <?php if (get_theme_mod('contact_email')): ?>
                                <p><strong><?php _e('Email:', 'elite-business-school'); ?></strong><br>
                                <a href="mailto:<?php echo esc_attr(get_theme_mod('contact_email')); ?>"><?php echo esc_html(get_theme_mod('contact_email')); ?></a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Related Programs -->
    <?php
    if ($tracks && !is_wp_error($tracks)):
        $related_query = new WP_Query(array(
            'post_type' => 'program',
            'posts_per_page' => 3,
            'post__not_in' => array(get_the_ID()),
            'tax_query' => array(
                array(
                    'taxonomy' => 'program_track',
                    'field' => 'term_id',
                    'terms' => $tracks[0]->term_id,
                ),
            ),
        ));

        if ($related_query->have_posts()):
        ?>
            <section class="section bg-light-gray">
                <div class="container">
                    <h2 class="text-center"><?php _e('Related Programs', 'elite-business-school'); ?></h2>
                    <div class="program-grid" style="margin-top: 3rem;">
                        <?php while ($related_query->have_posts()): $related_query->the_post(); ?>
                            <?php get_template_part('template-parts/content', 'program'); ?>
                        <?php endwhile; ?>
                    </div>
                </div>
            </section>
        <?php
        endif;
        wp_reset_postdata();
    endif;
    ?>
</article>

<style>
.program-hero {
    background: linear-gradient(135deg, var(--color-navy) 0%, var(--color-powder-blue) 100%);
    color: var(--color-white);
    padding: 4rem 0;
}

.program-hero .program-track-badge {
    background-color: rgba(255, 255, 255, 0.2);
    color: var(--color-white);
}

.program-hero .program-title {
    color: var(--color-white);
    margin: 1rem 0 1.5rem;
}

.program-hero .lead {
    color: rgba(255, 255, 255, 0.9);
    max-width: 800px;
}

.program-meta-hero {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 2rem;
    margin: 2rem 0;
    padding: 2rem;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
}

.meta-hero-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.meta-hero-item strong {
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    opacity: 0.8;
}

.meta-hero-item span {
    font-size: 1.125rem;
    font-weight: 600;
}

.program-hero-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}

.program-content-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
}

.program-featured-image {
    margin-bottom: 2rem;
    border-radius: 8px;
    overflow: hidden;
}

.program-description h2 {
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.program-outcomes {
    margin-top: 3rem;
    padding: 2rem;
    background-color: var(--color-beige);
    border-radius: 8px;
}

.outcomes-list {
    list-style: none;
    padding: 0;
}

.outcomes-list li {
    padding: 1rem 0;
    padding-left: 2rem;
    position: relative;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.outcomes-list li:last-child {
    border-bottom: none;
}

.outcomes-list li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--color-evergreen);
    font-weight: bold;
    font-size: 1.25rem;
}

.program-info-card,
.help-card {
    margin-bottom: 2rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    padding: 1rem 0;
    border-bottom: 1px solid var(--color-beige);
    gap: 0.5rem;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item strong {
    color: var(--color-powder-blue);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.sidebar-actions {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--color-beige);
}

@media (max-width: 1024px) {
    .program-content-grid {
        grid-template-columns: 1fr;
    }
    
    .program-sidebar {
        order: -1;
    }
}

@media (max-width: 768px) {
    .program-meta-hero {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .program-hero-actions {
        flex-direction: column;
    }
}
</style>

<?php
endwhile;
get_footer();
?>
