<?php

namespace Project\Theme;

function register_theme_menus()
{
    register_nav_menus(\apply_filters(addThemeHookPrefix('register_menus'), []));
}
add_action('init', __NAMESPACE__ . '\register_theme_menus');
