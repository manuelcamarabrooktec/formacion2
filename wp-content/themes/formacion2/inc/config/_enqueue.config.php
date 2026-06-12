<?php

namespace Project\Theme;

if (!defined('ABSPATH')) {
    die();
}

add_action('wp_enqueue_scripts', function () {
    $theme_version = wp_get_theme()->get('Version');
    $stylesheet_directory_uri = get_stylesheet_directory_uri();
    $main_style_deps = [];
    if (file_exists(get_stylesheet_directory() . '/dist/css/vendor.css')) {
        wp_enqueue_style(
            handle: addThemeSlugPrefix('css/vendor'),
            src: "{$stylesheet_directory_uri}/dist/css/vendor.css",
            ver: $theme_version
        );
        $main_style_deps[] = addThemeSlugPrefix('css/vendor');
    }
    wp_enqueue_style(
        handle: addThemeSlugPrefix('css/main'),
        src: "{$stylesheet_directory_uri}/dist/css/main.css",
        deps: $main_style_deps,
        ver: $theme_version
    );
    wp_enqueue_script(
        handle: addThemeSlugPrefix('js/main'),
        src: "{$stylesheet_directory_uri}/dist/js/main.min.js",
        deps: ['jquery'],
        ver: $theme_version,
        args: [
            'in_footer' => true,
        ]
    );
    wp_localize_script(
        handle: addThemeSlugPrefix('js/main'),
        object_name: 'theme_data',
        l10n: [
            'ajax_url' => admin_url('admin-ajax.php'),
            'site_url' => site_url(),
        ]
    );
});

add_action('admin_enqueue_scripts', function () {
    $theme_version = wp_get_theme()->get('Version');
    $stylesheet_directory_uri = get_stylesheet_directory_uri();
    $main_style_deps = [];
    if (file_exists(get_stylesheet_directory() . '/dist/css/vendor-admin.css')) {
        wp_enqueue_style(
            handle: addThemeSlugPrefix('css/vendor-admin'),
            src: "{$stylesheet_directory_uri}/dist/css/vendor-admin.css",
            ver: $theme_version
        );
        $main_style_deps[] = addThemeSlugPrefix('css/vendor-admin');
    }
    if (file_exists(get_stylesheet_directory() . '/dist/js/admin.css')) {
        wp_enqueue_style(
            handle: addThemeSlugPrefix('admin'),
            src: $stylesheet_directory_uri . '/dist/css/admin.css',
            deps: $main_style_deps,
            ver: $theme_version
        );
    }
    if (file_exists(get_stylesheet_directory() . '/dist/js/admin.min.js')) {
        wp_enqueue_script(
            handle: addThemeSlugPrefix('admin-scripts'),
            src: $stylesheet_directory_uri . '/dist/js/admin.min.js',
            deps: ['jquery'],
            ver: $theme_version,
            args: [
                'in_footer' => true,
            ]
        );
        wp_localize_script(
            handle: addThemeSlugPrefix('admin-scripts'),
            object_name: 'admin_theme_data',
            l10n: [
                'ajax_url' => admin_url('admin-ajax.php'),
                'site_url' => site_url(),
            ]
        );
    }
});

add_action('login_enqueue_scripts', function () {
    $theme_version = wp_get_theme()->get('Version');
    $stylesheet_directory_uri = get_stylesheet_directory_uri();
    $main_style_deps = [];
    if (file_exists(get_stylesheet_directory() . '/dist/css/vendor-login.css')) {
        wp_enqueue_style(
            handle: addThemeSlugPrefix('css/vendor-login'),
            src: "{$stylesheet_directory_uri}/dist/css/vendor-login.css",
            ver: $theme_version
        );
        $main_style_deps[] = addThemeSlugPrefix('css/vendor-admin');
    }
    if (file_exists(get_stylesheet_directory() . '/dist/js/login.css')) {
        wp_enqueue_style(
            handle: addThemeSlugPrefix('login'),
            src: $stylesheet_directory_uri . '/dist/css/login.css',
            deps: $main_style_deps,
            ver: $theme_version
        );
    }
    if (file_exists(get_stylesheet_directory() . '/dist/js/login.min.js')) {
        wp_enqueue_script(
            handle: addThemeSlugPrefix('login-scripts'),
            src: $stylesheet_directory_uri . '/dist/js/login.min.js',
            deps: ['jquery'],
            ver: $theme_version,
            args: [
                'in_footer' => true ,
            ]
        );
        wp_localize_script(
            handle: addThemeSlugPrefix('login-scripts'),
            object_name: 'login_theme_data',
            l10n: [
                'ajax_url' => admin_url('admin-ajax.php'),
                'site_url' => site_url(),
            ]
        );
    }
});
