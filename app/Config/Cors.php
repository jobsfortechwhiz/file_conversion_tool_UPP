<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Cross-Origin Resource Sharing (CORS) Configuration
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
 */
class Cors extends BaseConfig
{
    /**
     * The default CORS configuration.
     *
     * @var array{
     *      allowedOrigins: list<string>,
     *      allowedOriginsPatterns: list<string>,
     *      supportsCredentials: bool,
     *      allowedHeaders: list<string>,
     *      exposedHeaders: list<string>,
     *      allowedMethods: list<string>,
     *      maxAge: int,
     *  }
     */
  public array $default = [

    'allowedOrigins' => [
        'http://127.0.0.1:8081',
    'http://127.0.0.1:8082',
    'http://127.0.0.1:8083',
    'http://127.0.0.1:8084',
    'http://127.0.0.1:8085',
    ],

    'allowedOriginsPatterns' => [],

    'supportsCredentials' => false,

    'allowedHeaders' => [
        'Content-Type',
            'Authorization',
            'X-Requested-With',
            'Accept'
    ],

    'exposedHeaders' => [],

    'allowedMethods' => [
        'GET',
            'POST',
            'PUT',
            'PATCH',
            'DELETE',
            'OPTIONS'
    ],

    'maxAge' => 7200,
];
}
