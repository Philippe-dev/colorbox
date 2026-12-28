<?php

/**
 * @brief Colorbox, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Philippe aka amalgame and Tomtom
 *
 * @copyright GPL-2.0 [https://www.gnu.org/licenses/gpl-2.0.html]
 */

declare(strict_types=1);

namespace Dotclear\Plugin\colorbox;

use Dotclear\App;
use Dotclear\Helper\Process\TraitProcess;

class Install
{
    use TraitProcess;

    public static function init(): bool
    {
        return self::status(My::checkContext(My::INSTALL));
    }

    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        $settings = My::settings();

        $opts = [
            'transition'     => is_string($settings->colorbox_transition) ? $settings->colorbox_transition : 'elastic',
            'speed'          => is_int($settings->colorbox_speed) ? $settings->colorbox_speed : 350,
            'title'          => is_string($settings->colorbox_title) ? $settings->colorbox_title : 'true',
            'width'          => is_int($settings->colorbox_width) ? $settings->colorbox_width : 300,
            'height'         => is_int($settings->colorbox_height) ? $settings->colorbox_height : 100,
            'innerWidth'     => is_int($settings->colorbox_inner_width) ? $settings->colorbox_inner_width : 0,
            'innerHeight'    => is_int($settings->colorbox_inner_height) ? $settings->colorbox_inner_height : 0,
            'initialWidth'   => is_int($settings->colorbox_initial_width) ? $settings->colorbox_initial_width : 300,
            'initialHeight'  => is_int($settings->colorbox_initial_height) ? $settings->colorbox_initial_height : 100,
            'maxWidth'       => is_int($settings->colorbox_max_width) ? $settings->colorbox_max_width : '',
            'maxHeight'      => is_int($settings->colorbox_max_height) ? $settings->colorbox_max_height : '',
            'scalePhotos'    => is_bool($settings->colorbox_scale_photos) ? $settings->colorbox_scale_photos : true,
            'scrolling'      => is_bool($settings->colorbox_scrolling) ? $settings->colorbox_scrolling : true,
            'iframe'         => is_bool($settings->colorbox_iframe) ? $settings->colorbox_iframe : false,
            'opacity'        => is_string($settings->colorbox_opacity) ? $settings->colorbox_opacity : '0.85',
            'open'           => is_bool($settings->colorbox_open) ? $settings->colorbox_open : false,
            'preloading'     => is_bool($settings->colorbox_preloading) ? $settings->colorbox_preloading : true,
            'overlayClose'   => is_bool($settings->colorbox_overlay_close) ? $settings->colorbox_overlay_close : true,
            'loop'           => is_bool($settings->colorbox_loop) ? $settings->colorbox_loop : true,
            'slideshow'      => is_bool($settings->colorbox_slideshow) ? $settings->colorbox_slideshow : false,
            'slideshowSpeed' => is_string($settings->colorbox_slideshow_speed) ? $settings->colorbox_slideshow_speed : '2500',
            'slideshowAuto'  => is_bool($settings->colorbox_slideshow_auto) ? $settings->colorbox_slideshow_auto : false,
            'slideshowStart' => is_string($settings->colorbox_slideshow_start) ? $settings->colorbox_slideshow_start : __('Start slideshow'),
            'slideshowStop'  => is_string($settings->colorbox_slideshow_stop) ? $settings->colorbox_slideshow_stop : __('Stop slideshow'),
            'current'        => is_string($settings->colorbox_current) ? $settings->colorbox_current : __('{current} of {total}'),
            'previous'       => is_string($settings->colorbox_previous) ? $settings->colorbox_previous : __('previous'),
            'next'           => is_string($settings->colorbox_next) ? $settings->colorbox_next : __('next'),
            'close'          => is_string($settings->colorbox_close) ? $settings->colorbox_close : __('close'),
            'onOpen'         => is_string($settings->colorbox_on_open) ? $settings->colorbox_on_open : '',
            'onLoad'         => is_string($settings->colorbox_on_load) ? $settings->colorbox_on_load : '',
            'onComplete'     => is_string($settings->colorbox_on_complete) ? $settings->colorbox_on_complete : '',
            'onCleanup'      => is_string($settings->colorbox_on_cleanup) ? $settings->colorbox_on_cleanup : '',
            'onClosed'       => is_string($settings->colorbox_on_closed) ? $settings->colorbox_on_closed : '',
        ];

        $settings->put('colorbox_enabled', true, App::blogWorkspace()::NS_BOOL, 'Enable Colorbox plugin', false, true);
        $settings->put('colorbox_theme', 3, App::blogWorkspace()::NS_INT, 'Colorbox theme', false, true);
        $settings->put('colorbox_zoom_icon', false, App::blogWorkspace()::NS_BOOL, 'Enable Colorbox zoom icon', false, true);
        $settings->put('colorbox_zoom_icon_permanent', false, App::blogWorkspace()::NS_BOOL, 'Enable permanent Colorbox zoom icon', false, true);
        $settings->put('colorbox_position', false, App::blogWorkspace()::NS_BOOL, 'Colorbox zoom icon position', false, true);
        $settings->put('colorbox_user_files', true, App::blogWorkspace()::NS_BOOL, 'Colorbox user files in public folder', false, true);
        $settings->put('colorbox_selectors', '', App::blogWorkspace()::NS_STRING, 'Colorbox selectors', false, true);
        $settings->put('colorbox_legend', 'alt', App::blogWorkspace()::NS_STRING, 'Colorbox legend', false, true);
        $settings->put('colorbox_advanced', serialize($opts), App::blogWorkspace()::NS_STRING, 'Colorbox advanced options', false, true);

        return true;
    }
}
