<?php
/**
 * The template for displaying all pages
 *
 * @package Elite_Business_School
 */

get_header();
?>

<section class="section">
    <div class="container-narrow">
        <?php while (have_posts()): the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="page-header text-center mb-4">
                    <h1><?php the_title(); ?></h1>
                </header>

                <?php if (has_post_thumbnail()): ?>
                    <div class="page-featured-image" style="margin-bottom: 2rem;">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="page-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<?php
get_footer();
?>
