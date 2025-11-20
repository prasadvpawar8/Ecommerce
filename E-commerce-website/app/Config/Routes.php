<?php

namespace Config;

/**
 * Routes Configuration
 * 
 * Defines all application routes
 */

// We'll keep the routes simple for now and expand as needed
$routes = [
    '/' => 'Frontend\Home@index',
    'products' => 'Frontend\Product@index',
    'product/(\d+)' => 'Frontend\Product@detail',
];
