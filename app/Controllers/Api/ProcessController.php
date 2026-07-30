<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;

class ProcessController extends BaseApiController
{
    /**
     * API Status
     */
    public function index()
    {
        return $this->success([
            'name'        => 'Universal Processing Platform',
            'short_name'  => 'UPP',
            'version'     => '0.3.0',
            'api_version' => 'v1'
        ], 'API is ready');
    }
}