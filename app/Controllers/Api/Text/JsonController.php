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
use App\Modules\Text\Json\Operations\Flatten\DTO\JsonFlattenRequest;
use App\Modules\Text\Json\Operations\Flatten\Services\JsonFlattenService;
use App\Modules\Text\Json\Operations\Unflatten\DTO\JsonUnflattenRequest;
use App\Modules\Text\Json\Operations\Unflatten\Services\JsonUnflattenService;
use App\Modules\Text\Json\Operations\JsonToCsv\DTO\JsonToCsvRequest;

use App\Modules\Text\Json\Operations\JsonToCsv\Services\JsonToCsvService;

use App\Modules\Text\Json\Operations\CsvToJson\DTO\CsvToJsonRequest;
use App\Modules\Text\Json\Operations\CsvToJson\Services\CsvToJsonService;

use App\Modules\Text\Json\Operations\JsonDiff\DTO\JsonDiffRequest;
use App\Modules\Text\Json\Operations\JsonDiff\Services\JsonDiffService;
use App\Modules\Text\Json\Operations\JsonPatch\DTO\JsonPatchRequest;
use App\Modules\Text\Json\Operations\JsonPatch\Services\JsonPatchService;

use App\Modules\Text\Json\Operations\JsonMergePatch\DTO\JsonMergePatchRequest;

use App\Modules\Text\Json\Operations\JsonMergePatch\Services\JsonMergePatchService;

use App\Modules\Text\Json\Operations\SortKeys\DTO\JsonSortKeysRequest;
use App\Modules\Text\Json\Operations\SortKeys\Services\JsonSortKeysService;
use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\DTO\JsonRemoveDuplicateKeysRequest;
use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\Services\JsonRemoveDuplicateKeysService;
use App\Modules\Text\Json\Operations\JsonToXml\JsonToXmlOperation;
use App\Modules\Text\Json\Operations\JsonToXml\DTO\JsonToXmlRequest;

use App\Modules\Text\Json\Operations\XmlToJson\XmlToJsonOperation;
use App\Modules\Text\Json\Operations\XmlToJson\DTO\XmlToJsonRequest;
use App\Modules\Text\Json\Operations\JsonMerge\DTO\JsonMergeRequest;

use App\Modules\Text\Json\Operations\JsonMerge\Services\JsonMergeService;
use App\Modules\Text\Json\Operations\JsonToYaml\DTO\JsonToYamlRequest;
use App\Modules\Text\Json\Operations\JsonToYaml\JsonToYamlOperation;

use App\Modules\Text\Json\Operations\YamlToJson\DTO\YamlToJsonRequest;
use App\Modules\Text\Json\Operations\YamlToJson\YamlToJsonOperation;

use App\Modules\Text\Json\Operations\JsonToJavaClass\DTO\JsonToJavaClassRequest;
use App\Modules\Text\Json\Operations\JsonToJavaClass\JsonToJavaClassOperation;

use App\Modules\Text\Json\Operations\JavaClassToJson\DTO\JavaClassToJsonRequest;
use App\Modules\Text\Json\Operations\JavaClassToJson\JavaClassToJsonOperation;


use App\Modules\Text\Json\Operations\JsonToAvro\DTO\JsonToAvroRequest;
use App\Modules\Text\Json\Operations\JsonToAvro\JsonToAvroOperation;


use App\Modules\Text\Json\Operations\AvroToJson\DTO\AvroToJsonRequest;
use App\Modules\Text\Json\Operations\AvroToJson\AvroToJsonOperation;


use App\Modules\Text\Json\Operations\JsonToBase64\DTO\JsonToBase64Request;
use App\Modules\Text\Json\Operations\JsonToBase64\JsonToBase64Operation;


use App\Modules\Text\Json\Operations\Base64ToJson\DTO\Base64ToJsonRequest;
use App\Modules\Text\Json\Operations\Base64ToJson\Base64ToJsonOperation;

use App\Modules\Text\Json\Operations\JsonToSql\DTO\JsonToSqlRequest;
use App\Modules\Text\Json\Operations\JsonToSql\JsonToSqlOperation;

use App\Modules\Text\Json\Operations\SqlToJson\DTO\SqlToJsonRequest;
use App\Modules\Text\Json\Operations\SqlToJson\SqlToJsonOperation;

use App\Modules\Text\Json\Operations\JsonToProperties\DTO\JsonToPropertiesRequest;
use App\Modules\Text\Json\Operations\JsonToProperties\JsonToPropertiesOperation;

use App\Modules\Text\Json\Operations\PropertiesToJson\DTO\PropertiesToJsonRequest;
use App\Modules\Text\Json\Operations\PropertiesToJson\PropertiesToJsonOperation;

use App\Modules\Text\Json\Operations\JsonToIni\DTO\JsonToIniRequest;
use App\Modules\Text\Json\Operations\JsonToIni\JsonToIniOperation;

use App\Modules\Text\Json\Operations\IniToJson\DTO\IniToJsonRequest;
use App\Modules\Text\Json\Operations\IniToJson\IniToJsonOperation;

use App\Modules\Text\Json\Operations\JsonToHcl\JsonToHclOperation;
use App\Modules\Text\Json\Operations\JsonToHcl\DTO\JsonToHclRequest;

use App\Modules\Text\Json\Operations\HclToJson\HclToJsonOperation;
use App\Modules\Text\Json\Operations\HclToJson\DTO\HclToJsonRequest;

use App\Modules\Text\Json\Operations\JsonToGraphql\JsonToGraphqlOperation;
use App\Modules\Text\Json\Operations\JsonToGraphql\DTO\JsonToGraphqlRequest;

use App\Modules\Text\Json\Operations\GraphqlToJson\GraphqlToJsonOperation;
use App\Modules\Text\Json\Operations\GraphqlToJson\DTO\GraphqlToJsonRequest;

use App\Modules\Text\Json\Operations\JsonToExcel\JsonToExcelOperation;
use App\Modules\Text\Json\Operations\JsonToExcel\DTO\JsonToExcelRequest;

use App\Modules\Text\Json\Operations\ExcelToJson\ExcelToJsonOperation;
use App\Modules\Text\Json\Operations\ExcelToJson\DTO\ExcelToJsonRequest;

use App\Modules\Text\Json\Operations\JsonToTsv\DTO\JsonToTsvRequest;
use App\Modules\Text\Json\Operations\JsonToTsv\Services\JsonToTsvService;

use App\Modules\Text\Json\Operations\JsonToHtml\DTO\JsonToHtmlRequest;
use App\Modules\Text\Json\Operations\JsonToHtml\Services\JsonToHtmlService;

use App\Modules\Text\Json\Operations\JsonToMarkdown\DTO\JsonToMarkdownRequest;
use App\Modules\Text\Json\Operations\JsonToMarkdown\Services\JsonToMarkdownService;


use App\Modules\Text\Json\Operations\TsvToJson\DTO\TsvToJsonRequest;
use App\Modules\Text\Json\Operations\TsvToJson\Services\TsvToJsonService;
use App\Modules\Text\Json\Operations\MarkdownToJson\DTO\MarkdownToJsonRequest;
use App\Modules\Text\Json\Operations\MarkdownToJson\Services\MarkdownToJsonService;

use App\Modules\Text\Json\Operations\HtmlToJson\DTO\HtmlToJsonRequest;
use App\Modules\Text\Json\Operations\HtmlToJson\Services\HtmlToJsonService;

use App\Modules\Text\Json\Operations\BsonToJson\BsonToJsonOperation;
use App\Modules\Text\Json\Operations\BsonToJson\DTO\BsonToJsonRequest;
use App\Modules\Text\Json\Operations\BsonToJson\Validators\BsonToJsonValidator;


use App\Modules\Text\Json\Operations\JsonToBson\JsonToBsonOperation;
use App\Modules\Text\Json\Operations\JsonToBson\DTO\JsonToBsonRequest;
use App\Modules\Text\Json\Operations\JsonToBson\Services\JsonToBsonService;
use App\Modules\Text\Json\Operations\JsonToBson\Validators\JsonToBsonValidator;



class JsonController extends BaseApiController
{
    /**
     * API Status
     */

    private JsonToBsonService $jsonToBsonService;

    public function __construct()
    {
        $validator = new JsonToBsonValidator();

        $operation = new JsonToBsonOperation(
            $validator
        );

        $this->jsonToBsonService = new JsonToBsonService(
            $operation
        );
    }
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
    public function merge()
{
    $payload =
    $this->request->getJSON(true);

    $requestDto =
    new JsonMergeRequest(

        leftContent:
        $payload['leftContent'] ?? '',

        rightContent:
        $payload['rightContent'] ?? ''

    );

    $service =
    new JsonMergeService();

    $result =
    $service->merge(
        $requestDto
    );

    if (!$result->success) {

        return $this->error(
            "Merge failed.",
            $result->errors
        );

    }

    return $this->success(
    
        [

            'mergedContent' =>
                $result->mergedContent,

            'summary' =>
                $result->summary

        ],

        "Merged successfully."

    );
}
public function mergePatch()
{

    $payload =

        $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(

            'Request body must be valid JSON.',

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $requestDto =

        new JsonMergePatchRequest(

            leftContent:

                (string)($payload['leftContent'] ?? ''),

            rightContent:

                (string)($payload['rightContent'] ?? '')

        );

    $service =

        new JsonMergePatchService();

    $result =

        $service->generate(

            $requestDto

        );

    if (!$result->success) {

        return $this->error(

            'Merge Patch generation failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            'patch' => $result->patch,

        'summary' => $result->summary

        ],

        'Merge Patch generated successfully.'

    );

}
    public function patch()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonPatchRequest(

        leftContent: (string)($payload['leftContent'] ?? ''),

        rightContent: (string)($payload['rightContent'] ?? '')

    );

    $service = new JsonPatchService();

    $result = $service->generate($requestDto);

    if (!$result->success) {

        return $this->error(

            'Patch generation failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

           'patch' => $result->patch,

        'summary' => $result->summary

        ],

        'Patch generated successfully.'

    );
}
public function diff()
{
    $payload =

        $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(

            'Request body must be valid JSON.',

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $requestDto =

        new JsonDiffRequest(

            leftContent:

                (string)($payload['leftContent'] ?? ''),

            rightContent:

                (string)($payload['rightContent'] ?? '')

        );

    $service =

        new JsonDiffService();

    $result =

        $service->compare($requestDto);

    if (!$result->success) {

        return $this->error(

            'JSON comparison failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            'differences' =>

                $result->differences,
    

        'summary' => $result->summary

        ],

        'JSON compared successfully.'

    );
}
public function csvToJson()
{
    $payload =

        $this->request

            ->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(

            'Request body must be valid JSON.',

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $requestDto =

        new CsvToJsonRequest(

            content:

                (string)

                ($payload['content'] ?? '')

        );

    $service =

        new CsvToJsonService();

    $result =

        $service

            ->convert($requestDto);

    if (!$result->success) {

        return $this->error(

            'CSV conversion failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            'jsonContent'=>

                $result->jsonContent

        ],

        'CSV converted successfully.'

    );
}
 public function jsonToCsv()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonToCsvRequest(

        content: (string) ($payload['content'] ?? '')

    );

    $service = new JsonToCsvService();

    $result = $service->convert($requestDto);

    if (! $result->success) {

        return $this->error(

            'JSON to CSV conversion failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

   return $this->response
    ->download(
        $result->zipPath,
        null
    )
    ->setFileName(
        "output_csv.zip"
    );
}

 public function jsonToTsv()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonToTsvRequest(

        content: (string) ($payload['content'] ?? '')

    );

    $service = new JsonToTsvService();

    $result = $service->convert($requestDto);

    if (! $result->success) {

        return $this->error(

            'JSON to TSV conversion failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

  return $this->response
    ->download(
        $result->zipPath,
        null
    )
    ->setFileName(
        "output_tsv.zip"
    );
}

 public function jsonToMarkdown()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonToMarkdownRequest(

        content: (string) ($payload['content'] ?? '')

    );

    $service = new JsonToMarkdownService();

    $result = $service->convert($requestDto);

    if (! $result->success) {

        return $this->error(

            'JSON to Markdown conversion failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

return $this->response
    ->download(
        $result->zipPath,
        null
    )
    ->setFileName(
        "output_markdown.zip"
    );
}

 public function jsonToHtml()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonToHtmlRequest(

        content: (string) ($payload['content'] ?? '')

    );

    $service = new JsonToHtmlService();

    $result = $service->convert($requestDto);

    if (! $result->success) {

        return $this->error(

            'JSON to Html conversion failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

return $this->response
    ->download(
        $result->zipPath,
        null
    )
    ->setFileName(
        "output_html.zip"
    );
}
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

public function removeDuplicateKeys()
{
    $payload = $this->request->getJSON(true);

    $requestDto = new JsonRemoveDuplicateKeysRequest(

        content: (string)($payload['content'] ?? '')

    );

    $service = new JsonRemoveDuplicateKeysService();

    $result = $service->removeDuplicateKeys($requestDto);

    if (!$result->success) {

        return $this->error(

            'Duplicate key removal failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            'cleanedContent' =>

                $result->cleanedContent

        ],

        'Duplicate keys removed successfully.'

    );
}

public function flatten()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonFlattenRequest(

        content: (string)($payload['content'] ?? '')

    );

    $service = new JsonFlattenService();

    $result = $service->flatten($requestDto);

    if (!$result->success) {

        return $this->error(

            'JSON flattening failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            'flattenedContent' =>

                $result->flattenedContent

        ],

        'JSON flattened successfully.'

    );
}
public function unflatten()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonUnflattenRequest(

        content: (string)($payload['content'] ?? '')

    );

    $service = new JsonUnflattenService();

    $result = $service->Unflatten($requestDto);

    if (!$result->success) {

        return $this->error(

            'JSON unflattening failed.',

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            'unflattenedContent' =>

                $result->unflattenedContent

        ],

        'JSON unflattened successfully.'

    );
}
public function sortKeys()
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

    $requestDto = new JsonSortKeysRequest(
        content: (string) ($payload['content'] ?? ''),
        indent: (int) ($payload['indent'] ?? 4)
    );
 log_message('error', print_r($payload, true));
    $service = new JsonSortKeysService();

    $result = $service->sortKeys($requestDto);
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
             'sortedContent' => $result->sortedContent
        ],
        'JSON sorted successfully.'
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

public function jsonToXml()
{
    $payload = $this->request->getJSON(true);

    $requestDto = new JsonToXmlRequest(
        content: (string)($payload['content'] ?? '')
    );

    $operation = new JsonToXmlOperation();

    $result = $operation->execute($requestDto);

    if (!$result->success) {

        return $this->error(
            'JSON conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    return $this->success(
        [
            'xmlContent' => $result->xmlContent
        ],
        'JSON converted successfully.'
    );
}

public function xmlToJson()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new XmlToJsonRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new XmlToJsonOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'XML conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    return $this->success(
        [
            'jsonContent' => $result->jsonContent
        ],
        'XML converted successfully.'
    );
}

public function jsonToYaml()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new jsonToYamlRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new jsonToYamlOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'json conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    return $this->success(
        [
             "yamlContent"=>$result->yamlContent
        ],
        'converted to yaml successfully.'
    );
}

public function yamlToJson()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new yamlToJsonRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new yamlToJsonOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'json conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    return $this->success(
        [
            'jsonContent' => $result->jsonContent
        ],
        'converted to Json successfully.'
    );
}

public function jsonToJavaClass()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new jsonToJavaClassRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new jsonToJavaClassOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'XML conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    return $this->success(
        [
            "javaCode"=>$result->javaCode
        ],
        'converted to java successfully.'
    );
}

public function javaClassToJson()
{
    $payload =

        $this->request->getJSON(true);

    $requestDto =

        new JavaClassToJsonRequest(

            content:(string)($payload['content'] ?? '')

        );

    $operation =

        new JavaClassToJsonOperation();

    $result =

        $operation->execute($requestDto);

    if(!$result->success){

        return $this->error(

            "Conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            "jsonContent"=>$result->jsonContent

        ],

        "Java converted successfully."

    );
}

public function sqlToJson()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid sql.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new SqlToJsonRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new SqlToJsonOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'sql conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

   return $this->success(

    [

        'jsonContent'=>$result->jsonContent

    ],

    'SQL converted successfully.'

);
}

public function avroToJson()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new AvroToJsonRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new AvroToJsonOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'XML conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    return $this->success(
        [
            'jsonContent' => $result->jsonContent
        ],
        'converted to Json successfully.'
    );
}

public function jsonToAvro()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonToAvroRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new JsonToAvroOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'XML conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

return $this->success(

    [

        'schemaContent'=>$result->schemaContent

    ],

    'Schema generated successfully.'

);
}

public function JsonToSql()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonToSqlRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new JsonToSqlOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'Json conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

return $this->success(

    [

        "sqlContent"=>$result->sqlContent

    ],

    "Converted successfully."

);
}
public function base64ToJson()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new Base64ToJsonRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new Base64ToJsonOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'XML conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    return $this->success(
        [
            'jsonContent' => $result->jsonContent
        ],
        'converted to Json successfully.'
    );
}

public function jsonToBase64()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new JsonToBase64Request(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new JsonToBase64Operation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'XML conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

return $this->success(

    [

        'Base64Content' => $result->Base64Content

    ],

    'Encoded successfully.'

);
}

public function jsonToProperties()
{
    
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }
 log_message('error','JSON TO PROPERTIES');
    $requestDto = new JsonToPropertiesRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new JsonToPropertiesOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'Json conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

return $this->success(

    [

       'propertiesContent'=>$result->propertiesContent

    ],

    "Converted successfully."

);
}

public function propertiesToJson()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    $requestDto = new PropertiesToJsonRequest(
        content: (string)($payload['content'] ?? '')
    );

   $operation = new PropertiesToJsonOperation();

$result = $operation->execute($requestDto);


    if (!$result->success) {

        return $this->error(
            'conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );

    }

    return $this->success(
        [
            'jsonContent' => $result->jsonContent
        ],
        'converted to Json successfully.'
    );
}


public function jsonToIni()
{

    $payload =

        $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(

            'Request body must be valid JSON.',

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $dto =

        new JsonToIniRequest(

            content:(string)

            ($payload["content"] ?? "")

        );

    $operation =

        new JsonToIniOperation();

    $result =

        $operation->execute($dto);

    if (!$result->success) {

        return $this->error(

            "INI conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            "iniContent"=>$result->iniContent

        ],

        "INI generated successfully."

    );

}

public function iniToJson()
{

    $payload =

        $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(

            'Request body must be valid.',

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $dto =

        new IniToJsonRequest(

            content:(string)

            ($payload["content"] ?? "")

        );

    $operation =

        new IniToJsonOperation();

    $result =

        $operation->execute($dto);

    if (!$result->success) {

        return $this->error(

            "JSON conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            "jsonContent"=>$result->jsonContent

        ],

        "JSON generated successfully."

    );

}

public function jsonToHcl()
{

    $payload =

        $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(

            "Request body must be valid JSON.",

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $dto =

        new JsonToHclRequest(

            content:(string)

            ($payload["content"] ?? "")

        );

    $operation =

        new JsonToHclOperation();

    $result =

        $operation->execute($dto);

    if (!$result->success) {

        return $this->error(

            "HCL conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            "hclContent"=>$result->hclContent

        ],

        "HCL generated successfully."

    );

}

public function hclToJson()
{

    $payload =

        $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(

            "Request body must be valid HCL.",

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $dto =

        new HclToJsonRequest(

            content:(string)

            ($payload["content"] ?? "")

        );

    $operation =

        new HclToJsonOperation();

    $result =

        $operation->execute($dto);

    if (!$result->success) {

        return $this->error(

            "JSON conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            "jsonContent"=>$result->jsonContent

        ],

        "JSON generated successfully."

    );

}

public function jsonToGraphql()
{

    $payload =

        $this->request->getJSON(true);

    if(!is_array($payload)){

        return $this->error(

            "Request body must be valid JSON.",

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $dto =

        new JsonToGraphqlRequest(

            content:(string)

            ($payload["content"] ?? "")

        );

    $operation =

        new JsonToGraphqlOperation();

    $result =

        $operation->execute($dto);

    if(!$result->success){

        return $this->error(

            "GraphQL conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            "graphqlContent"=>$result->graphqlContent

        ],

        "GraphQL generated successfully."

    );

}

public function graphqlToJson()
{

    $payload=$this->request->getJSON(true);

    if(!is_array($payload)){

        return $this->error(

            "Request body must be valid GraphQL.",

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $dto=new GraphqlToJsonRequest(

        content:(string)

        ($payload["content"] ?? "")

    );

    $operation=new GraphqlToJsonOperation();

    $result=$operation->execute($dto);

    if(!$result->success){

        return $this->error(

            "JSON conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            "jsonContent"=>$result->jsonContent

        ],

        "JSON generated successfully."

    );

}

public function jsonToExcel()
{

    $payload =

        $this->request->getJSON(true);

    if (!is_array($payload)) {

        return $this->error(

            "Request body must be valid JSON.",

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $dto =

        new JsonToExcelRequest(

            content:(string)

            ($payload["content"] ?? "")

        );

    $operation =

        new JsonToExcelOperation();

    $result =

        $operation->execute($dto);

    if (!$result->success) {

        return $this->error(

            "Excel conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

 return $this->response
    ->download(
        $result->zipPath,
        null
    )
    ->setFileName(
        "output_excel.zip"
    );

}

public function excelToJson()
{

    $file=

        $this->request->getFile("file");

    if(!$file){

        return $this->error(

            "Excel file missing.",

            [],

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    $dto=

        new ExcelToJsonRequest(

            $file

        );

    $operation=

        new ExcelToJsonOperation();

    $result=

        $operation->execute($dto);

    if(!$result->success){

        return $this->error(

            "JSON conversion failed.",

            $result->errors,

            ResponseInterface::HTTP_BAD_REQUEST

        );

    }

    return $this->success(

        [

            "jsonContent"=>$result->jsonContent

        ],

        "JSON generated successfully."

    );

}

public function tsvToJson()
{
/*
    $request =

        new TsvToJsonRequest(

            $this->request

                 ->getPost(

                     "content"

                 ) ?? ""

        );
        */
        
      $data = $this->request->getJSON(true);

log_message('error', print_r($data, true));

$request = new TsvToJsonRequest(
    $data['content'] ?? ''
);

    $service =

        new TsvToJsonService();

    $result =

        $service->convert(

            $request

        );

    return

        $this->response

             ->setJSON(

                 $result

                 
             );

}

public function markdownToJson()
{
    $data = $this->request->getJSON(true);

    log_message(
        'error',
        'MarkdownToJson REQUEST: ' .
        print_r($data, true)
    );

    $request = new MarkdownToJsonRequest(
        $data['content'] ?? ''
    );

    $service = new MarkdownToJsonService();

    $result = $service->convert($request);

    return $this->response->setJSON($result);
}

public function htmlToJson()
{
    $data = $this->request->getJSON(true);

    log_message(
        'error',
        'HtmlToJson REQUEST: ' .
        print_r($data, true)
    );

    $request = new HtmlToJsonRequest(
        $data['content'] ?? ''
    );

    $service = new HtmlToJsonService();

    $result = $service->convert($request);

    return $this->response->setJSON($result);
}

public function bsonToJson()
{
    try {

        $content =
            $this->request->getBody();

        if ($content === '') {

            $content =
                $this->request
                    ->getPost('content');
        }

        $validator =
            new BsonToJsonValidator();

        $operation =
            new BsonToJsonOperation(
                $validator
            );

        $request =
            new BsonToJsonRequest(
                $content
            );

        $jsonContent =
            $operation->execute(
                $request
            );

        return $this->response->setJSON([
            'success' => true,
            'jsonContent' => $jsonContent,
            'errors' => []
        ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'BsonToJson ERROR: '
            . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'jsonContent' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

/*
public function jsonToBson()
{
    try {

        $body =
            $this->request->getJSON(
                true
            );

        $content =
            $body['content']
            ?? '';

        $validator =
            new JsonToBsonValidator();

        $operation =
            new JsonToBsonOperation(
                $validator
            );

        $request =
            new JsonToBsonRequest(
                $content
            );

        $bson =
            $operation->execute(
                $request
            );

        return $this->response->setJSON([
            'success' => true,
            'bsonContent' => base64_encode(
                $bson
            ),
            'filename' => 'converted.bson',
            'errors' => []
        ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToBson ERROR: '
            . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'bsonContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}
    */

public function jsonToBson()
{
    try {

        $content = $this->request->getPost('content');

        log_message(
            'error',
            'JsonToBson CONTENT RECEIVED: ' . $content
        );

        if (!$content) {

            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'success' => false,
                    'bsonContent' => '',
                    'filename' => '',
                    'errors' => [
                        'JSON content is empty.'
                    ]
                ]);
        }

        $request = new JsonToBsonRequest(
            $content
        );

        $bson = $this->jsonToBsonService->convert(
            $request
        );

        return $this->response->setJSON([
            'success' => true,
            'bsonContent' => base64_encode($bson),
            'filename' => 'output.bson',
            'errors' => []
        ]);

    } catch (\Throwable $e) {

        log_message(
            'error',
            'JsonToBson ERROR: ' . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'success' => false,
                'bsonContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}
}