<?php

declare(strict_types=1);

namespace App\Services;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform
 * --------------------------------------------------------------------------
 *
 * Standard response generator.
 *
 * Every API response must pass through this service.
 */

final class ResponseService
{
    /**
     * Success Response
     */
    public static function success(
        array $data = [],
        string $message = 'Success'
    ): array {

        return [

            'success' => true,

            'message' => $message,

            'timestamp' => date(DATE_ATOM),

            'data' => $data,

        ];

    }

    /**
     * Error Response
     */
    public static function error(
        string $message = 'Error',
        array $errors = []
    ): array {

        return [

            'success' => false,

            'message' => $message,

            'timestamp' => date(DATE_ATOM),

            'errors' => $errors,

        ];

    }

    /**
     * Validation Error
     */
    public static function validation(
        array $errors
    ): array {

        return [

            'success' => false,

            'message' => 'Validation Failed',

            'timestamp' => date(DATE_ATOM),

            'errors' => $errors,

        ];

    }

    /**
     * Processor Output
     */
    public static function processor(
        string $processor,
        array $result,
        float $executionTime
    ): array {

        return [

            'success' => true,

            'processor' => $processor,

            'executionTime' => round($executionTime, 6),

            'timestamp' => date(DATE_ATOM),

            'data' => $result,

        ];

    }
}