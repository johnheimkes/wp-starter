<?php
/**
 * Colour scheme toggle block.
 *
 * Renders nothing unless the site follows the visitor's light / dark
 * preference (see App/Theme/ColorScheme.php), which also prints the script
 * that makes the button work.
 *
 * @package Starter
 */

use Starter\App\Theme\ColorScheme;

if (! ColorScheme::isAuto()) {
    return;
}

$starter_to_light = __('Switch to light mode', 'wp-starter-theme');
$starter_to_dark  = __('Switch to dark mode', 'wp-starter-theme');
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes the attributes. ?>>
    <button type="button" class="starter-color-scheme-toggle" aria-label="<?php echo esc_attr($starter_to_light); ?>" aria-pressed="true" data-label-light="<?php echo esc_attr($starter_to_light); ?>" data-label-dark="<?php echo esc_attr($starter_to_dark); ?>">
        <svg class="starter-color-scheme-toggle__sun" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4.5"/><path d="M12 1.5v2.5M12 20v2.5M1.5 12H4M20 12h2.5M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8"/></svg>
        <svg class="starter-color-scheme-toggle__moon" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11Z"/></svg>
    </button>
</div>
