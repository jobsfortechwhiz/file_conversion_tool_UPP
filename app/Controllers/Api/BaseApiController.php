<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\ApiResponseService;
use CodeIgniter\HTTP\ResponseInterface;

abstract class BaseApiController extends BaseController
{
    protected ApiResponseService $responseService;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);

        $this->responseService = new ApiResponseService();
    }

    protected function success(
        mixed $data = null,
        string $message = 'Success',
        int $statusCode = ResponseInterface::HTTP_OK,
        array $meta = []
    ) {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON(
                $this->responseService->success(
                    $data,
                    $message,
                    $meta
                )
            );
    }

    protected function error(
        string $message = 'Error',
        array $errors = [],
        int $statusCode = ResponseInterface::HTTP_BAD_REQUEST,
        mixed $data = null,
        array $meta = []
    ) {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON(
                $this->responseService->error(
                    $message,
                    $errors,
                    $data,
                    $meta
                )
            );
    }
}