<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('api/v1', static function ($routes) {

    /*
    |--------------------------------------------------------------------------
    | Text Module
    |--------------------------------------------------------------------------
    */

    $routes->group('text', static function ($routes) {

    $routes->get('/', 'Api\Text\JsonController::index');
      
    $routes->options(
    'json/format',
    static function () {

        return service('response');

    }
);
    $routes->post(
        'json/format',
        'Api\Text\JsonController::format'
    );

});

});

/*
|--------------------------------------------------------------------------
| API v1
|--------------------------------------------------------------------------
*/

$routes->group('api/v1', static function ($routes) {

    $routes->get('/', 'Api\ProcessController::index');

});

$routes->get(
    'api/process',
    'Api\ProcessController::index'
);
