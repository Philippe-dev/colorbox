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
use Dotclear\Helper\File\Path;

class Frontend
{
    use TraitProcess;

    public static function init(): bool
    {
        return self::status(My::checkContext(My::FRONTEND));
    }

    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        // Don't do things in frontend if plugin disabled
        $settings = My::settings();
        if (!$settings->getBool('colorbox_enabled', false)) {
            return false;
        }

        App::behavior()->addBehavior('publicHeadContent', self::publicHeadContent(...));
        App::behavior()->addBehavior('publicFooterContent', self::publicFooterContent(...));

        return true;
    }

    public static function publicHeadContent(): string
    {
        $settings = My::settings();

        echo
        My::cssLoad('colorbox_common.css') .
        My::cssLoad('/themes/' . $settings->colorbox_theme . '/colorbox_theme.css');

        $system   = App::blog()->settings()->get('system');
        $user_css = $settings->colorbox_theme . '/colorbox_user.css';

        if ($settings->getBool('colorbox_user_files', false)) {
            $colorbox_user_path = $system->getStr('public_path', false) . '/colorbox/themes/';
            $colorbox_user_url  = $system->getStr('public_url', false) . '/colorbox/themes/';
        } else {
            $colorbox_user_path = $system->getStr('themes_path', false) . '/' . $system->getStr('theme', false) . '/colorbox/themes/';
            $colorbox_user_url  = App::blog()->getQmarkURL() . 'tf=/colorbox/themes/';
        }

        if (file_exists(Path::fullFromRoot($colorbox_user_path . $user_css, DC_ROOT))) {
            echo
            '<link rel="stylesheet" href="' . $colorbox_user_url . $user_css . '">' . "\n";
        }

        return '';
    }

    public static function publicFooterContent(): string
    {
        // Settings
        $settings = My::settings();

        $icon_width  = 16;
        $icon_height = 16;

        echo
        My::jsLoad('jquery.colorbox.min.js') .
        '<script>' . "\n" .
        "//<![CDATA[\n";

        $selectors = '.post' . ($settings->getStr('colorbox_selectors', false) !== '' ? ',' . $settings->getStr('colorbox_selectors', false) : '');
        $iconUrl   = My::fileURL('/themes/' . $settings->colorbox_theme) . '/images/zoom.png';
        $permanent = $settings->getBool('colorbox_zoom_icon_permanent', false);
        $iconLeft  = $settings->getBool('colorbox_position', false);

        echo
        '$(function () {' . "\n" .
        '$("' . $selectors . '").each(function (index) {' . "\n" .
            'var links = $(this).find("a[href]").filter(function () {' . "\n" .
                'return /\.(jpe?g|bmp|png|gif|webp|avif)$/i.test($(this).attr("href"));' . "\n" .
            '}).addClass("colorbox_zoom").attr("rel", "colorbox-" + (index + 1));' . "\n";

        if ($permanent) {
            $left = 'offset.left - parent.left';
            if (!$iconLeft) {
                $left .= ' + img.outerWidth() - ' . $icon_width;
            }

            echo
            'links.each(function () {' . "\n" .
                'var img = $(this).find("img");' . "\n" .
                'if (!img.length) return;' . "\n" .
                'var offset = img.offset();' . "\n" .
                'var parent = img.offsetParent().offset();' . "\n" .
                '$("<span>").css({' . "\n" .
                    'position: "absolute",' . "\n" .
                    'zIndex: 10,' . "\n" .
                    'width: ' . $icon_width . ',' . "\n" .
                    'height: ' . $icon_height . ',' . "\n" .
                    'top: offset.top - parent.top,' . "\n" .
                    'left: ' . $left . ',' . "\n" .
                    'background: "url(' . $iconUrl . ') top left no-repeat"' . "\n" .
                '}).appendTo(this);' . "\n" .
            '});' . "\n";
        }

        // End of the loop over the selectors
        echo '});' . "\n";

        if ($settings->getBool('colorbox_zoom_icon', false) && !$permanent) {
            $hoverLeft = 'offset.left';
            if (!$iconLeft) {
                $hoverLeft .= ' + img.outerWidth() - ' . $icon_width;
            }

            echo
            'var magnify = $(\'<img id="colorbox_magnify" style="display:none;pointer-events:none;padding:0;margin:0;z-index:10;width:' . $icon_width . 'px;height:' . $icon_height . 'px;position:absolute;top:0;left:0;" src="' . $iconUrl . '" alt="">\').prependTo("body");' . "\n" .
            '$("a.colorbox_zoom img").on("click", function () {' . "\n" .
                '$(this).removeClass("colorbox_hovered");' . "\n" .
            '}).hover(function () {' . "\n" .
                'var img = $(this).addClass("colorbox_hovered");' . "\n" .
                'var offset = img.offset();' . "\n" .
                'magnify.css({top: offset.top, left: ' . $hoverLeft . '}).show();' . "\n" .
            '}, function () {' . "\n" .
                '$(this).removeClass("colorbox_hovered");' . "\n" .
                'magnify.hide();' . "\n" .
            '});' . "\n";
        }

        $opts   = [];
        $legend = $settings->getStr('colorbox_legend', false);

        foreach (unserialize($settings->getStr('colorbox_advanced', false)) as $k => $v) {
            if ($v === '') {
                if ($k == 'title' && $legend == 'alt') {
                    $opts[] = $k . ': function(){return $(this).find(\'img\').attr(\'alt\');}';
                } elseif ($k == 'title' && $legend == 'title') {
                    $opts[] = $k . ': function(){return $(this).attr(\'title\');}';
                } elseif ($k == 'title' && $legend == 'description') {
                    $opts[] = $k . ': function(){if ($(this).parent().prop(\'tagName\') === \'FIGURE\'){return $(this).next(\'figcaption\').text();} else return $(this).find(\'img\').attr(\'alt\');}';
                } elseif ($k == 'title' && $legend == 'none') {
                    $opts[] = $k . ': \'\'';
                } else {
                    $opts[] = $k . ': false';
                }
            } elseif (is_bool($v)) {
                $opts[] = $k . ': ' . ($v ? 'true' : 'false');
            } elseif (is_numeric($v)) {
                $opts[] = $k . ': ' . $v;
            } elseif (is_string($v)) {
                if ($k == 'onOpen' || $k == 'onLoad' || $k == 'onComplete' || $k == 'onCleanup' || $k == 'onClosed') {
                    $opts[] = $k . ': function(){return ' . $v . '}';
                } else {
                    $opts[] = $k . ": '" . $v . "'";
                }
            }
        }

        echo
        '$("a[rel*=\'colorbox-\']").colorbox({' . implode(",\n", $opts) . '});' . "\n" .
        "});\n" .
        "\n//]]>\n" .
        "</script>\n";

        return '';
    }
}
