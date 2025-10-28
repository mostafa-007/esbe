<?php
/**
 * The main template file
 *
 * @package Elite_Business_School
 */

get_header();
?>

<div class="container section">
    <?php if (have_posts()): ?>
        <div class="blog-grid">
            <?php while (have_posts()): the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('card'); ?>>
                    <?php if (has_post_thumbnail()): ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('large', array('class' => 'card-image')); ?>
                        </a>
                    <?php endif; ?>
                    
                    <div class="card-content">
                        <div class="card-meta">
                            <span><?php echo get_the_date(); ?></span>
                            <span><?php the_category(', '); ?></span>
                        </div>
                        
                        <h2 class="card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        
                        <div class="card-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <a href="<?php the_permalink(); ?>" class="btn btn-outline">
                            <?php _e('Read More', 'elite-business-school'); ?>
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => __('&larr; Previous', 'elite-business-school'),
                'next_text' => __('Next &rarr;', 'elite-business-school'),
            ));
            ?>
        </div>

    <?php else: ?>
        <p><?php _e('No posts found.', 'elite-business-school'); ?></p>
    <?php endif; ?>
</div>

<style>
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.pagination {
    text-align: center;
    margin-top: 3rem;
}

.pagination .nav-links {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
}

.pagination a,
.pagination span {
    display: inline-block;
    padding: 0.75rem 1.25rem;
    border: 2px solid var(--color-navy);
    border-radius: 4px;
    color: var(--color-navy);
    transition: var(--transition);
}

.pagination a:hover,
.pagination .current {
    background-color: var(--color-navy);
    color: var(--color-white);
}
</style>

<?php
get_footer();
?>
