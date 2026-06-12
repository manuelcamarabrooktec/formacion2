<?php

namespace Brooktec\Helpers;

use Brooktec\Loader;

(new Loader())
    ->load(
        [
            'helpers' => ['autoload' => true],
        ],
        base_dir: __DIR__,
        namespace: __NAMESPACE__
    );
