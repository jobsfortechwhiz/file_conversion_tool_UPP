<?php

namespace App\Services;

class ApiResponseService
{
    public function success(
        mixed $data = null,
        string $message = 'Success',
        array $meta = []
    ): array {
        return [
            'success' => true,
            'message' => $message,
            'data'    => $data,
            'errors'  => [],
            'meta'    => $meta,
        ];
    }

    public function error(
        string $message = 'Error',
        array $errors = [],
        mixed $data = null,
        array $meta = []
    ): array {
        return [
            'success' => false,
            'message' => $message,
            'data'    => $data,
            'errors'  => $errors,
            'meta'    => $meta,
        ];
    }
}