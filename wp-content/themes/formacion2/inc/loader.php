<?php

namespace Project\Theme;

use Brooktec\Loader;

if (!defined('ABSPATH')) {
    die();
}

(new Loader())
    ->load(
        [
            'config/definitions',
            'config' => [
                'files' => [
                    'disable',
                    'enqueue',
                    'menus',
                    'security',
                    'support',
                ],
                'prefix' => '_',
            ],
        ],
        base_dir: __DIR__
    );
