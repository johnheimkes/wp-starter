<?php

/**
 * ACF Module: Content columns
 *
 * @global $data
 */

use Starter\App\Fields\ACF;
use Starter\App\Fields\Util;

$headline     = ACF::getField('headline', $data);
$subheading   = ACF::getField('subheading', $data);
$btn_title    = ACF::getField('button_title', $data);
$btn_link     = ACF::getField('button_link', $data);
$columns      = ACF::getRowsLayout('column', $data);
$background   = ACF::getField('background-color', $data);
$header_align = ACF::getField('header-alignment', $data);

switch ($header_align) {
    case 'center':
        $header_class = 'content-columns__header--center';
        break;
    case 'right':
        $header_class = 'content-columns__header--right';
        break;
    default:
        $header_class = 'content-columns__header--left';
}

$col_class = '';
if (count($columns) === 1) {
    $col_class .= 'no-flex';
}
?>

<div class="module content-columns" style="background-color: <?php echo esc_attr($background); ?>;">
    <div class="container">
        <div class="content-columns__header <?php echo $header_class; ?>">
            <?php
            if (! empty($headline)) {
                echo Util::getHTML(
                    $headline,
                    'h2',
                    ['class' => 'content-columns__title hdg hdg--3']
                );
            }

            if (! empty($subheading)) {
                echo Util::getHTML(
                    $subheading,
                    'h3',
                    ['class' => 'content-columns__subheading hdg hdg--2']
                );
            }
            ?>
            <?php if (! empty($btn_link) && ! empty($btn_title)) : ?>
                <div class="content-columns__cta">
                    <a href="<?php echo get_permalink($btn_link); ?>"
                       class="btn btn--default"><?php echo esc_html($btn_title); ?></a>
                </div>
            <?php endif; ?>
        </div>
        <div class="row content-columns__columns">
            <?php foreach ($columns as $column) : ?>
                <?php
                $skinny_column = array_key_exists('skinny-column', $column) ? $column['skinny-column'] : '';

                if ($skinny_column === '1') {
                    $col_class .= ' skinny-column';
                }
                ?>
                <div class="col-md <?php echo $col_class; ?>">
                    <div class="content-columns__column entry__content <?php echo str_contains($column['content'], 'youtube.com') ? 'entry__content__embed' : ''; ?>">
                        <?php echo apply_filters('the_content', $column['content']); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
