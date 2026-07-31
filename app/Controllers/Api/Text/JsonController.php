<?php

namespace App\Controllers\Api\Text;

use App\Controllers\Api\BaseApiController;
use App\Modules\Text\Json\Operations\Format\DTO\JsonFormatRequest;
use App\Modules\Text\Json\Operations\Format\Services\JsonFormatService;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Text\Json\Operations\Minify\DTO\JsonMinifyRequest;
use App\Modules\Text\Json\Operations\Minify\Services\JsonMinifyService;
use App\Modules\Text\Json\Operations\Validate\DTO\JsonValidateRequest;
use App\Modules\Text\Json\Operations\Validate\Services\JsonValidateService;
use App\Modules\Text\Json\Operations\Escape\DTO\JsonEscapeRequest;
use App\Modules\Text\Json\Operations\Escape\Services\JsonEscapeService;
use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeRequest;
use App\Modules\Text\Json\Operations\Unescape\Services\JsonUnescapeService;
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
    log_message('debug', 'CONTENT LENGTH: ' . strlen($payload['content'] ?? ''));

    if (! is_array($payload)) {
        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }
    log_message('debug', 'RAW PAYLOAD: ' . json_encode($payload));
log_message('debug', 'CONTENT RECEIVED: ' . $payload['content']);

$content = (string) ($payload['content'] ?? '');

log_message('debug', 'FIRST 100 CHARS');
log_message('debug', substr($content, 0, 100));

log_message('debug', 'LAST 100 CHARS');
log_message('debug', substr($content, -100));

    $requestDto = new JsonFormatRequest(
        content: (string) ($payload['content'] ?? ''),
        indent: (int) ($payload['indent'] ?? 4)
    );
 log_message('error', print_r($payload, true));
    $service = new JsonFormatService();

    $result = $service->format($requestDto);
    log_message('debug', 'JSON BEFORE SERVICE:');
log_message('debug', $requestDto->content);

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

    return $this->error(
    'Invalid JSON.',
    $result->errors,
    ResponseInterface::HTTP_UNPROCESSABLE_ENTITY
);

}

return $this->success(
    [
        'minifiedContent' => $result->minifiedContent
        
    ],
    'JSON minified successfully.'
);
}

public function validateJson(): ResponseInterface
{
    $payload = $this->request->getJSON(true);

    $request = new JsonValidateRequest(
    $payload['content'] ?? ''
);

$service = new JsonValidateService();

$result = $service->validate($request);

if (!$result->success) {

    return $this->error(
    'Invalid JSON.',
    $result->errors,
    ResponseInterface::HTTP_UNPROCESSABLE_ENTITY
);

}

return $this->success(
    [
        'isValid' => true
    ],
    'JSON is valid.'
);
}

public function escapeJson(): ResponseInterface
{
    $payload = $this->request->getJSON(true);

    $request = new JsonEscapeRequest(
    $payload['content'] ?? ''
);

$service = new JsonEscapeService();

$result = $service->escape($request);

if (!$result->success) {

    return $this->error(
        'Invalid JSON.',
        $result->errors,
        ResponseInterface::HTTP_UNPROCESSABLE_ENTITY
    );

}

return $this->success(
    [
        'escapedContent' => $result->escapedContent
    ],
    'JSON escaped successfully.'
);
}

public function UnescapeJson(): ResponseInterface
{
    $payload = $this->request->getJSON(true);

$request = new JsonUnescapeRequest(
    $payload['content'] ?? ''
);

$service = new JsonUnescapeService();

$result = $service->Unescape($request);

if (!$result->success) {

    return $this->error(
        'Invalid JSON.',
        $result->errors,
        ResponseInterface::HTTP_UNPROCESSABLE_ENTITY
    );

}

return $this->success(
    [
        'UnescapedContent' => $result->UnescapedContent
    ],
    'JSON unescaped successfully.'
);
}

}