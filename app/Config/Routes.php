<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('api/v1', static function ($routes) {

    $routes->group('text', static function ($routes) {

        $routes->get('/', 'Api\Text\JsonController::index');

        // FORMAT
        $routes->options('json/format', static function () {
            return service('response');
        });

        $routes->post(
            'json/format',
            'Api\Text\JsonController::format'
        );

        // MINIFY
        $routes->options('json/minify', static function () {
            return service('response');
        });

        $routes->post(
            'json/minify',
            'Api\Text\JsonController::minify'
        );

        $routes->options(
    'json/validate',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/validate',
    'Api\Text\JsonController::validateJson'
);

 $routes->options(
    'json/escape',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/escape',
    'Api\Text\JsonController::escapeJson'
);

$routes->options(
    'json/unescape',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/unescape',
    'Api\Text\JsonController::UnescapeJson'
);
    });

});

/*
|--------------------------------------------------------------------------
| API v1
|--------------------------------------------------------------------------


$routes->group('api/v1', static function ($routes) {

    $routes->get('/', 'Api\ProcessController::index');

    $routes->get(
    'api/process',
    'Api\ProcessController::index'
);
    $routes->options(
    'json/minify',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/minify',
    'Api\Text\JsonController::minify'
);

});

*/



