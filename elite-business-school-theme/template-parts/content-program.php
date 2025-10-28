<?php
/**
 * Template part for displaying program content in archive
 *
 * @package Elite_Business_School
 */

$duration = get_post_meta(get_the_ID(), '_program_duration', true);
$format = get_post_meta(get_the_ID(), '_program_format', true);
$price = get_post_meta(get_the_ID(), '_program_price', true);
$start_date = get_post_meta(get_the_ID(), '_program_start_date', true);

$tracks = get_the_terms(get_the_ID(), 'program_track');
$track_class = '';
if ($tracks && !is_wp_error($tracks)) {
    $track_class = $tracks[0]->slug;
}
?>

<article id="program-<?php the_ID(); ?>" <?php post_class('program-card'); ?>>
    <?php if ($tracks && !is_wp_error($tracks)): ?>
        <span class="program-track-badge <?php echo esc_attr($track_class); ?>">
            <?php echo esc_html($tracks[0]->name); ?>
        </span>
    <?php endif; ?>
    
    <h3 class="program-title">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h3>
    
    <?php if (has_excerpt()): ?>
        <div class="program-excerpt">
            <?php the_excerpt(); ?>
        </div>
    <?php endif; ?>
    
    <div class="program-meta">
        <?php if ($duration): ?>
            <span class="meta-item">
                <strong><?php _e('Duration:', 'elite-business-school'); ?></strong> <?php echo esc_html($duration); ?>
            </span>
        <?php endif; ?>
        
        <?php if ($format): ?>
            <span class="meta-item">
                <strong><?php _e('Format:', 'elite-business-school'); ?></strong> <?php echo esc_html(ucfirst($format)); ?>
            </span>
        <?php endif; ?>
        
        <?php if ($price): ?>
            <span class="meta-item">
                <strong><?php _e('Investment:', 'elite-business-school'); ?></strong> <?php echo esc_html($price); ?>
            </span>
        <?php endif; ?>
    </div>
    
    <div class="program-actions">
        <a href="<?php the_permalink(); ?>" class="btn btn-outline">
            <?php _e('Learn More', 'elite-business-school'); ?>
        </a>
        <?php if (get_post_meta(get_the_ID(), '_program_brochure_url', true)): ?>
            <button class="btn btn-secondary download-brochure" data-program-id="<?php echo get_the_ID(); ?>" data-program-title="<?php echo esc_attr(get_the_title()); ?>">
                <?php _e('Download Brochure', 'elite-business-school'); ?>
            </button>
        <?php endif; ?>
    </div>
</article>

<style>
.program-meta {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin: 1.5rem 0;
    font-size: 0.9375rem;
}

.meta-item {
    color: var(--color-text-light);
}

.program-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
    flex-wrap: wrap;
}

.program-actions .btn {
    flex: 1;
    min-width: 140px;
}
</style>
