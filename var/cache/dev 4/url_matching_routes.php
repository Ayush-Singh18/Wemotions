<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/api/register' => [[['_route' => 'api_register', '_controller' => 'App\\Controller\\AuthController::register'], null, ['POST' => 0], null, false, false, null]],
        '/api/me' => [[['_route' => 'api_me', '_controller' => 'App\\Controller\\AuthController::me'], null, ['GET' => 0], null, false, false, null]],
        '/api/login' => [[['_route' => 'api_manual_login', '_controller' => 'App\\Controller\\LoginController::login'], null, ['POST' => 0], null, false, false, null]],
        '/api/videos' => [[['_route' => 'api_video_upload', '_controller' => 'App\\Controller\\VideoController::upload'], null, ['POST' => 0], null, false, false, null]],
        '/api/videos/feed' => [[['_route' => 'api_videos_feed', '_controller' => 'App\\Controller\\VideoController::feed'], null, ['GET' => 0], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/api/users/([^/]++)/(?'
                    .'|follow(*:71)'
                    .'|unfollow(*:86)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        71 => [[['_route' => 'api_follow', '_controller' => 'App\\Controller\\FollowController::follow'], ['id'], ['POST' => 0], null, false, false, null]],
        86 => [
            [['_route' => 'api_unfollow', '_controller' => 'App\\Controller\\FollowController::unfollow'], ['id'], ['POST' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
