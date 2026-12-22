<?php

use Ryra\Core\Date\Date;

return [
    'resolver' => 'memory', // or redis

    'datacenter' => -1,

    'start_time_stamp' => Date::parse('2025-01-01 00:00:00')->getTimestamp(),
];