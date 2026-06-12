<?php

namespace Project\Theme;

if (!defined('ABSPATH')) {
    die();
}

get_header();

echo apply_filters(addThemeHookPrefix('pre_render'), '<main>');
while (have_posts()) :
    the_post();
    the_content();
    do_action('modulengine/render');
endwhile;
echo apply_filters(addThemeHookPrefix('post_render'), '</main>');

get_footer();
