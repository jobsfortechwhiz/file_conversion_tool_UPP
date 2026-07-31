<?php

namespace App\Controllers\Api\Text;

use App\Controllers\Api\BaseApiController;
use App\Modules\Text\Json\Operations\Format\DTO\JsonFormatRequest;
use App\Modules\Text\Json\Operations\Format\Services\JsonFormatService;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Text\Json\Operations\Minify\DTO\JsonMinifyRequest;
use App\Modules\Text\Json\Operations\Minify\Services\JsonMinifyService;

class JsonController extends BaseApiController
{
    /**
     * API Status
     */
    public function index()
    {
        return $this->success([
            'module' => 'Text',
            'tool'   => 'JSON'
        ], 'JSON API Ready');
    }

    /**
     * Format JSON
     */
public function format()
{
    $payload = $this->request->getJSON(true);

    if (! is_array($payload)) {
        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }

    $requestDto = new JsonFormatRequest(
        content: (string) ($payload['content'] ?? ''),
        indent: (int) ($payload['indent'] ?? 4)
    );

    $service = new JsonFormatService();

    $result = $service->format($requestDto);

    if (! $result->success) {
        return $this->error(
            'JSON formatting failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }

    return $this->success(
        [
            'formattedContent' => $result->formattedContent
        ],
        'JSON formatted successfully.'
    );
}

public function minify(): ResponseInterface
{
    $payload = $this->request->getJSON(true);

    $request = new JsonMinifyRequest(
        $payload['content'] ?? ''
    );

    $service = new JsonMinifyService();

    $result = $service->minify($request);

if (!$result->success) {

    return $this->failValidation(
        $result->errors,
        'Invalid JSON.'
    );

}

return $this->success(
    [
        'minifiedContent' => $result->minifiedContent
    ],
    'JSON minified successfully.'
);
}
}