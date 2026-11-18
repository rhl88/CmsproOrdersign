<?php

return [
    'meal' => [
        'breakfast' => [
            'name' => '早餐',
            'start' => '07:00',
            'end' => '07:30',
            'icon' => 'fa fa-coffee',
            'color' => '#f5a623',
        ],
        'lunch' => [
            'name' => '午餐',
            'start' => '08:00',
            'end' => '10:00',
            'icon' => 'fa fa-cutlery',
            'color' => '#4a90d9',
        ],
        'dinner' => [
            'name' => '晚餐',
            'start' => '14:00',
            'end' => '17:00',
            'icon' => 'fa fa-moon-o',
            'color' => '#9b59b6',
        ],
    ],

    'sign' => [
        'allow_cross_meal' => false,
        'require_password' => true,
        'keep_login_days' => 999,
    ],
];
