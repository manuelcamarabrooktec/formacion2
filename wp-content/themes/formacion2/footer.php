<?php

namespace Project\Theme;

if (!defined('ABSPATH')) {
    die();
}

?>
        <?php do_action(addThemeHookPrefix('footer')); ?>
        <div id="wp-scripts">
            <?php wp_footer(); ?>
            <?php do_action(addThemeHookPrefix('post_body_scripts')); ?>
        </div>
    </body>
</html>
