<?php

/**
 * Main theme loader.
 *
 * You probably don't need to edit this file.
 */

namespace Project\Theme;

use Brooktec\Loader;

if (!defined('ABSPATH')) {
    die();
}

require_once __DIR__ . '/core/lib/Loader.php';

if (class_exists('Brooktec\Loader')) {
    (new Loader())
        ->load(
            [
                'core/loader',
                'inc/loader',
            ],
            base_dir: __DIR__
        );
}
