<?php

/**
 * The template part for displaying a message that posts cannot be found.
 *
 * @package Starter
 */

?>

<section class="no-results not-found">

    <header class="page__header">
        <h1 class="hdg hdg--1">
            <?php _e('Nothing Found', 'wp-starter'); ?>
        </h1>
    </header><!-- .entry__header -->

    <div class="page__content">
        <?php
        if (is_home() && current_user_can('publish_posts')) {
            printf(
                '<p>' . wp_kses(
                    /* Translators: 1: link to WP admin new post page. */
                    __('Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'wp-starter'),
                    [
                        'a' => [
                            'href' => [],
                        ],
                    ]
                ) . '</p>',
                esc_url(admin_url('post-new.php'))
            );
        } elseif (is_search()) {
            ?>
            <p>
                <?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'wp-starter'); ?>
            </p>
            <?php
            get_search_form();
        } else {
            ?>
            <p>
                <?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'wp-starter'); ?>
            </p>
            <?php
            get_search_form();
        }
        ?>
    </div><!-- .page__content -->

</section><!-- .no-results -->
