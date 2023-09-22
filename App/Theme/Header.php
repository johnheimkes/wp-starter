<?php

namespace Starter\App\Theme;

use Starter\App\Fields\Options;
use Starter\App\Fields\Util;
use Starter\App\Media;

/**
 * Class Header
 *
 * @package Starter\App
 */
class Header
{
    /**
     * Get header logo.
     * Returns logo if no custom logo is set.
     *
     * @return bool|string
     */
    public static function getHeaderLogo(): bool|string
    {
        $logo = Options::getSiteOption('header_logo');

        if (! empty($logo)) {
            return Util::getImageHTML(
                Media::getAttachmentByID($logo),
                'full',
                ['class' => 'header__logo']
            );
        }

        return Media::getSvg('main-logo');
    }

    /**
     * Get favicon image URL.
     * Returns favicon URL if no custom favicon is set.
     *
     * @return bool|string
     */
    public static function getFaviconUrl(): bool|string
    {
        $favicon = Options::getSiteOption('favicon');

        if (! empty($favicon)) {
            return esc_url(\wp_get_attachment_url($favicon));
        }

        return esc_url(STARTER_THEME_PATH_URL . 'assets/images/favicon.svg');
    }
}
