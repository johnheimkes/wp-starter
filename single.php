<?php

/**
 * The template for displaying all single posts.
 *
 * @package Starter
 */

get_header();
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); // @codingStandardsIgnoreLine ?>
    <div class="module hero"
         style="background: url('<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>') no-repeat top center; background-size: cover;">
        <div class="container">
            <div class="hero__content">
                <div class="hero__heading">
                    <h1 class="hero__page-title hdg hdg--1"><?php the_title(); ?></h1>
                    <div class="post--header">
                        <span class="post-header--author">By <?php the_author(); ?></span>
                        <span class="post-header--date"><?php the_date('F j, Y'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="blog-post">
        <div class="container entry__content">
            <?php the_content(); ?>
        </div>
    </div>
<?php endwhile; endif; // @codingStandardsIgnoreLine?>
<?php get_footer();
