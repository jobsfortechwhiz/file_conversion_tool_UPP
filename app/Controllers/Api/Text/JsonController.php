<?php

namespace App\Controllers\Api\Text;

use App\Controllers\Api\BaseApiController;

class JsonController extends BaseApiController
{
    public function index()
    {
        return $this->success([
            'module' => 'Text',
            'tool'   => 'JSON'
        ], 'JSON API Ready');
    }
}