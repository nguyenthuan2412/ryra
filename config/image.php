<?php

use Ryra\Core\Image\Modifiers\Cover;
use Ryra\Core\Image\Modifiers\ToWebp;

return [
    'driver' => 'auto',

    'options' => [],

    'styles' => [
        'cover_1920x526' => [
            Cover::class => ['width' => 1920, 'height' => 526],
            ToWebp::class => ['quality' => 75, 'strip' => true]
        ]
    ]
];
