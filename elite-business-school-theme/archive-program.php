<?php
/**
 * Template for displaying program archive
 *
 * @package Elite_Business_School
 */

get_header();
?>

<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <h1><?php _e('Our Programmes', 'elite-business-school'); ?></h1>
            <p class="lead"><?php _e('Choose from our comprehensive range of executive education programs designed to accelerate your leadership journey.', 'elite-business-school'); ?></p>
        </div>

        <!-- Track Filter/Navigation -->
        <div class="track-filter">
            <button class="filter-btn active" data-track="all"><?php _e('All Programs', 'elite-business-school'); ?></button>
            <button class="filter-btn" data-track="track-1"><?php _e('Track 1: Executive Programs', 'elite-business-school'); ?></button>
            <button class="filter-btn" data-track="track-2"><?php _e('Track 2: Microcredentials', 'elite-business-school'); ?></button>
            <button class="filter-btn" data-track="track-3"><?php _e('Track 3: Corporate Training', 'elite-business-school'); ?></button>
        </div>

        <?php
        // Get all program tracks
        $tracks = get_terms(array(
            'taxonomy' => 'program_track',
            'hide_empty' => false,
        ));

        if ($tracks && !is_wp_error($tracks)):
            foreach ($tracks as $track):
                // Get programs for this track
                $programs_query = new WP_Query(array(
                    'post_type' => 'program',
                    'posts_per_page' => -1,
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'program_track',
                            'field' => 'term_id',
                            'terms' => $track->term_id,
                        ),
                    ),
                ));

                if ($programs_query->have_posts()):
                ?>
                    <div class="track-section" id="<?php echo esc_attr($track->slug); ?>" data-track="<?php echo esc_attr($track->slug); ?>">
                        <h2 class="track-title"><?php echo esc_html($track->name); ?></h2>
                        <?php if ($track->description): ?>
                            <p class="track-description"><?php echo esc_html($track->description); ?></p>
                        <?php endif; ?>

                        <?php
                        // Group by lines if Track 1
                        if ($track->slug === 'track-1'):
                            $lines = get_terms(array(
                                'taxonomy' => 'program_line',
                                'hide_empty' => false,
                            ));

                            if ($lines && !is_wp_error($lines)):
                                ?>
                                <div class="lines-tabs">
                                    <?php foreach ($lines as $index => $line): ?>
                                        <button class="line-tab <?php echo $index === 0 ? 'active' : ''; ?>" data-line="<?php echo esc_attr($line->slug); ?>">
                                            <?php echo esc_html($line->name); ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>

                                <?php foreach ($lines as $index => $line):
                                    $line_programs = new WP_Query(array(
                                        'post_type' => 'program',
                                        'posts_per_page' => -1,
                                        'tax_query' => array(
                                            'relation' => 'AND',
                                            array(
                                                'taxonomy' => 'program_track',
                                                'field' => 'term_id',
                                                'terms' => $track->term_id,
                                            ),
                                            array(
                                                'taxonomy' => 'program_line',
                                                'field' => 'term_id',
                                                'terms' => $line->term_id,
                                            ),
                                        ),
                                    ));

                                    if ($line_programs->have_posts()):
                                    ?>
                                        <div class="line-content <?php echo $index === 0 ? 'active' : ''; ?>" data-line="<?php echo esc_attr($line->slug); ?>">
                                            <div class="program-grid">
                                                <?php while ($line_programs->have_posts()): $line_programs->the_post(); ?>
                                                    <?php get_template_part('template-parts/content', 'program'); ?>
                                                <?php endwhile; ?>
                                            </div>
                                        </div>
                                    <?php
                                    endif;
                                    wp_reset_postdata();
                                endforeach;
                                ?>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="program-grid">
                                <?php while ($programs_query->have_posts()): $programs_query->the_post(); ?>
                                    <?php get_template_part('template-parts/content', 'program'); ?>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php
                endif;
                wp_reset_postdata();
            endforeach;
        else:
            ?>
            <p><?php _e('No programs found.', 'elite-business-school'); ?></p>
        <?php endif; ?>
    </div>
</section>

<style>
.track-filter {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-bottom: 3rem;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 0.75rem 1.5rem;
    border: 2px solid var(--color-navy);
    background-color: transparent;
    color: var(--color-navy);
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    transition: var(--transition);
}

.filter-btn:hover,
.filter-btn.active {
    background-color: var(--color-navy);
    color: var(--color-white);
}

.track-section {
    margin-bottom: 4rem;
    padding-top: 2rem;
    border-top: 2px solid var(--color-beige);
}

.track-section:first-of-type {
    border-top: none;
}

.track-title {
    color: var(--color-navy);
    margin-bottom: 1rem;
}

.track-description {
    color: var(--color-text-light);
    margin-bottom: 2rem;
    max-width: 800px;
}

.lines-tabs {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    border-bottom: 2px solid var(--color-beige);
    overflow-x: auto;
}

.line-tab {
    padding: 1rem 1.5rem;
    border: none;
    background-color: transparent;
    color: var(--color-powder-blue);
    cursor: pointer;
    font-weight: 600;
    border-bottom: 3px solid transparent;
    transition: var(--transition);
    white-space: nowrap;
}

.line-tab:hover,
.line-tab.active {
    color: var(--color-navy);
    border-bottom-color: var(--color-evergreen);
}

.line-content {
    display: none;
}

.line-content.active {
    display: block;
}

@media (max-width: 768px) {
    .track-filter {
        flex-direction: column;
    }
    
    .filter-btn {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track filtering
    const filterBtns = document.querySelectorAll('.filter-btn');
    const trackSections = document.querySelectorAll('.track-section');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const trackFilter = this.dataset.track;
            
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Show/hide tracks
            if (trackFilter === 'all') {
                trackSections.forEach(section => section.style.display = 'block');
            } else {
                trackSections.forEach(section => {
                    if (section.dataset.track === trackFilter) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
            }
        });
    });
    
    // Line tabs (Track 1)
    const lineTabs = document.querySelectorAll('.line-tab');
    const lineContents = document.querySelectorAll('.line-content');
    
    lineTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const lineSlug = this.dataset.line;
            const parent = this.closest('.track-section');
            
            // Update active tab
            parent.querySelectorAll('.line-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Show/hide content
            parent.querySelectorAll('.line-content').forEach(content => {
                if (content.dataset.line === lineSlug) {
                    content.classList.add('active');
                } else {
                    content.classList.remove('active');
                }
            });
        });
    });
});
</script>

<?php
get_footer();
?>
