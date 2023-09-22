<?php

/**
 * ACF Module: Content Area
 *
 * @global $data
 */

use Starter\App\Fields\ACF;
use Starter\App\Fields\Util;

$headline    = ACF::getField('headline', $data);
$description = ACF::getField('description', $data);
$content     = ACF::getField('content', $data);
$background  = ACF::getField('background-color', $data);

$text_colors = ($background === '#474342') ? '#fff' : '#2D2A29';
$styles      = "background-color: {$background}; color: {$text_colors};";
?>

<div class="module content-area" style="<?php echo esc_attr($styles); ?>">
    <div class="container">
        <div class="content-area__heading">
            <?php
            echo nl2br(Util::getHTML(
                $headline,
                'h2',
                ['class' => 'content-area__title hdg hdg--1']
            ));
            ?>
        </div>
        <?php if (! empty($description)) : ?>
            <div class="content-area__description">
                <?php echo apply_filters('the_content', $description); ?>
            </div>
        <?php endif; ?>
        <div class="content-area__body">
            <?php echo apply_filters('the_content', $content); ?>
        </div>
    </div>
</div>
