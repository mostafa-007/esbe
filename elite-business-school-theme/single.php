<?php
/**
 * The template for displaying single blog posts
 *
 * @package Elite_Business_School
 */

get_header();
?>

<section class="section">
    <div class="container">
        <div class="blog-single-layout">
            <article class="blog-single-content">
                <?php while (have_posts()): the_post(); ?>
                    
                    <header class="entry-header">
                        <div class="entry-meta">
                            <span class="posted-on"><?php echo get_the_date(); ?></span>
                            <span class="sep">·</span>
                            <span class="categories"><?php the_category(', '); ?></span>
                            <span class="sep">·</span>
                            <span class="author"><?php _e('By', 'elite-business-school'); ?> <?php the_author(); ?></span>
                        </div>
                        
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                    </header>

                    <?php if (has_post_thumbnail()): ?>
                        <div class="entry-featured-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <?php if (has_tag()): ?>
                        <div class="entry-tags">
                            <strong><?php _e('Tags:', 'elite-business-school'); ?></strong>
                            <?php the_tags('', ', '); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-navigation">
                        <div class="nav-previous">
                            <?php previous_post_link('%link', '← %title'); ?>
                        </div>
                        <div class="nav-next">
                            <?php next_post_link('%link', '%title →'); ?>
                        </div>
                    </div>

                <?php endwhile; ?>

                <?php
                if (comments_open() || get_comments_number()):
                    comments_template();
                endif;
                ?>
            </article>

            <aside class="blog-sidebar">
                <?php if (is_active_sidebar('sidebar-1')): ?>
                    <?php dynamic_sidebar('sidebar-1'); ?>
                <?php else: ?>
                    <!-- Default Sidebar Content -->
                    <div class="widget card">
                        <div class="card-content">
                            <h3><?php _e('Recent Posts', 'elite-business-school'); ?></h3>
                            <?php
                            $recent_posts = new WP_Query(array(
                                'posts_per_page' => 5,
                                'post__not_in' => array(get_the_ID()),
                            ));
                            
                            if ($recent_posts->have_posts()):
                                echo '<ul style="list-style: none; padding: 0;">';
                                while ($recent_posts->have_posts()): $recent_posts->the_post();
                                    echo '<li style="padding: 0.75rem 0; border-bottom: 1px solid var(--color-beige);">';
                                    echo '<a href="' . get_permalink() . '">' . get_the_title() . '</a>';
                                    echo '</li>';
                                endwhile;
                                echo '</ul>';
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                    </div>

                    <div class="widget card">
                        <div class="card-content">
                            <h3><?php _e('Categories', 'elite-business-school'); ?></h3>
                            <?php
                            wp_list_categories(array(
                                'title_li' => '',
                                'style' => 'list',
                            ));
                            ?>
                        </div>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<style>
.blog-single-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
}

.entry-header {
    margin-bottom: 2rem;
}

.entry-meta {
    color: var(--color-text-light);
    font-size: 0.9375rem;
    margin-bottom: 1rem;
}

.entry-meta .sep {
    margin: 0 0.5rem;
}

.entry-title {
    margin-bottom: 1.5rem;
}

.entry-featured-image {
    margin-bottom: 2rem;
    border-radius: 8px;
    overflow: hidden;
}

.entry-content {
    line-height: 1.8;
}

.entry-content p {
    margin-bottom: 1.5rem;
}

.entry-content h2,
.entry-content h3 {
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.entry-tags {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--color-beige);
}

.entry-tags a {
    display: inline-block;
    padding: 0.5rem 1rem;
    margin: 0.25rem;
    background-color: var(--color-beige);
    border-radius: 4px;
    font-size: 0.875rem;
}

.entry-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 2px solid var(--color-beige);
    gap: 2rem;
}

.nav-previous,
.nav-next {
    flex: 1;
}

.nav-next {
    text-align: right;
}

.nav-previous a,
.nav-next a {
    font-weight: 600;
    color: var(--color-navy);
}

.blog-sidebar .widget {
    margin-bottom: 2rem;
}

.blog-sidebar .widget h3 {
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid var(--color-beige);
}

.blog-sidebar ul {
    list-style: none;
    padding: 0;
}

.blog-sidebar li {
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--color-beige);
}

.blog-sidebar li:last-child {
    border-bottom: none;
}

@media (max-width: 1024px) {
    .blog-single-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
get_footer();
?>
