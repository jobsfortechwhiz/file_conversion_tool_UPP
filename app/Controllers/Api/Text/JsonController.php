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

use App\Modules\Text\Json\Helpers\JsonToJavaClassHelper;

use App\Modules\Text\Json\Operations\JsonToJavaClass\DTO\JsonToJavaClassRequest;

use App\Modules\Text\Json\Operations\JsonToJavaClass\JsonToJavaClassOperation;

use App\Modules\Text\Json\Operations\JsonToJavaClass\Services\JsonToJavaClassService;

use App\Modules\Text\Json\Operations\JsonToJavaClass\Validators\JsonToJavaClassValidator;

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

use App\Modules\Text\Json\Helpers\BsonToJsonHelper;

use App\Modules\Text\Json\Operations\BsonToJson\BsonToJsonOperation;

use App\Modules\Text\Json\Operations\BsonToJson\Services\BsonToJsonService;

use App\Modules\Text\Json\Operations\BsonToJson\Validators\BsonToJsonValidator;

use App\Modules\Text\Json\Operations\BsonToJson\DTO\BsonToJsonRequest;
use App\Modules\Text\Json\Operations\JsonToBson\DTO\JsonToBsonRequest;
use App\Modules\Text\Json\Operations\JsonToBson\Validators\JsonToBsonValidator;
use App\Modules\Text\Json\Operations\JsonToBson\JsonToBsonOperation;
use App\Modules\Text\Json\Operations\JsonToBson\Services\JsonToBsonService;
use App\Modules\Text\Json\Helpers\JsonToBsonHelper;

use App\Modules\Text\Json\Operations\JsonToPython\DTO\JsonToPythonRequest;
use App\Modules\Text\Json\Helpers\JsonToPythonHelper;
use App\Modules\Text\Json\Operations\JsonToPython\JsonToPythonOperation;
use App\Modules\Text\Json\Operations\JsonToPython\Services\JsonToPythonService;
use App\Modules\Text\Json\Operations\JsonToPython\Validators\JsonToPythonValidator;

use App\Modules\Text\Json\Helpers\PythonToJsonHelper;
use App\Modules\Text\Json\Operations\PythonToJson\DTO\PythonToJsonRequest;
use App\Modules\Text\Json\Operations\PythonToJson\PythonToJsonOperation;
use App\Modules\Text\Json\Operations\PythonToJson\Services\PythonToJsonService;
use App\Modules\Text\Json\Operations\PythonToJson\Validators\PythonToJsonValidator;

use App\Modules\Text\Json\Helpers\JavaScriptToJsonHelper;

use App\Modules\Text\Json\Operations\JavaScriptToJson\DTO\JavaScriptToJsonRequest;

use App\Modules\Text\Json\Operations\JavaScriptToJson\JavaScriptToJsonOperation;

use App\Modules\Text\Json\Operations\JavaScriptToJson\Services\JavaScriptToJsonService;

use App\Modules\Text\Json\Operations\JavaScriptToJson\Validators\JavaScriptToJsonValidator;

use App\Modules\Text\Json\Helpers\JsonToJavaScriptHelper;
use App\Modules\Text\Json\Helpers\JsonToTypeScriptHelper;
use App\Modules\Text\Json\Helpers\TypeScriptToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonToCSharpHelper;
use App\Modules\Text\Json\Helpers\CSharpToJsonHelper;

use App\Modules\Text\Json\Operations\JsonToJavaScript\JsonToJavaScriptOperation;
use App\Modules\Text\Json\Operations\JsonToTypeScript\JsonToTypeScriptOperation;
use App\Modules\Text\Json\Operations\TypeScriptToJson\TypeScriptToJsonOperation;
use App\Modules\Text\Json\Operations\JsonToCSharp\JsonToCSharpOperation;
use App\Modules\Text\Json\Operations\CSharpToJson\CSharpToJsonOperation;

use App\Modules\Text\Json\Operations\JsonToJavaScript\DTO\JsonToJavaScriptRequest;
use App\Modules\Text\Json\Operations\JsonToTypeScript\DTO\JsonToTypeScriptRequest;
use App\Modules\Text\Json\Operations\TypeScriptToJson\DTO\TypeScriptToJsonRequest;
use App\Modules\Text\Json\Operations\JsonToCSharp\DTO\JsonToCSharpRequest;
use App\Modules\Text\Json\Operations\CSharpToJson\DTO\CSharpToJsonRequest;

use App\Modules\Text\Json\Operations\JsonToJavaScript\Validators\JsonToJavaScriptValidator;
use App\Modules\Text\Json\Operations\JsonToTypeScript\Validators\JsonToTypeScriptValidator;
use App\Modules\Text\Json\Operations\TypeScriptToJson\Validators\TypeScriptToJsonValidator;
use App\Modules\Text\Json\Operations\JsonToCSharp\Validators\JsonToCSharpValidator;
use App\Modules\Text\Json\Operations\CSharpToJson\Validators\CSharpToJsonValidator;

use App\Modules\Text\Json\Operations\JsonToJavaScript\Services\JsonToJavaScriptService;
use App\Modules\Text\Json\Operations\JsonToTypeScript\Services\JsonToTypeScriptService;
use App\Modules\Text\Json\Operations\TypeScriptToJson\Services\TypeScriptToJsonService;
use App\Modules\Text\Json\Operations\JsonToCSharp\Services\JsonToCSharpService;
use App\Modules\Text\Json\Operations\CSharpToJson\Services\CSharpToJsonService;

use App\Modules\Text\Json\Helpers\JsonToPhpHelper;
use App\Modules\Text\Json\Helpers\PhpToJsonHelper;

use App\Modules\Text\Json\Helpers\JsonToCPlusPlusHelper;
use App\Modules\Text\Json\Helpers\CPlusPlusToJsonHelper;

use App\Modules\Text\Json\Helpers\JsonToGoHelper;
use App\Modules\Text\Json\Helpers\GoToJsonHelper;

use App\Modules\Text\Json\Operations\JsonToPhp\JsonToPhpOperation;
use App\Modules\Text\Json\Operations\PhpToJson\PhpToJsonOperation;

use App\Modules\Text\Json\Operations\JsonToCPlusPlus\JsonToCPlusPlusOperation;
use App\Modules\Text\Json\Operations\CPlusPlusToJson\CPlusPlusToJsonOperation;

use App\Modules\Text\Json\Operations\JsonToGo\JsonToGoOperation;
use App\Modules\Text\Json\Operations\GoToJson\GoToJsonOperation;

use App\Modules\Text\Json\Helpers\KotlinToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonToKotlinHelper;

use App\Modules\Text\Json\Operations\KotlinToJson\DTO\KotlinToJsonRequest;
use App\Modules\Text\Json\Operations\KotlinToJson\KotlinToJsonOperation;
use App\Modules\Text\Json\Operations\KotlinToJson\Services\KotlinToJsonService;
use App\Modules\Text\Json\Operations\KotlinToJson\Validators\KotlinToJsonValidator;


use App\Modules\Text\Json\Operations\JsonToKotlin\DTO\JsonToKotlinRequest;
use App\Modules\Text\Json\Operations\JsonToKotlin\JsonToKotlinOperation;
use App\Modules\Text\Json\Operations\JsonToKotlin\Services\JsonToKotlinService;
use App\Modules\Text\Json\Operations\JsonToKotlin\Validators\JsonToKotlinValidator;

use App\Modules\Text\Json\Operations\JsonToPhp\Validators\JsonToPhpValidator;
use App\Modules\Text\Json\Operations\JsonToPhp\Services\JsonToPhpService;

use App\Modules\Text\Json\Operations\PhpToJson\Validators\PhpToJsonValidator;
use App\Modules\Text\Json\Operations\PhpToJson\Services\PhpToJsonService;

use App\Modules\Text\Json\Operations\CPlusPlusToJson\Validators\CPlusPlusToJsonValidator;
use App\Modules\Text\Json\Operations\CPlusPlusToJson\Services\CPlusPlusToJsonService;


use App\Modules\Text\Json\Operations\JsonToCPlusPlus\Validators\JsonToCPlusPlusValidator;
use App\Modules\Text\Json\Operations\JsonToCPlusPlus\Services\JsonToCPlusPlusService;


use App\Modules\Text\Json\Operations\JsonToGo\Validators\JsonToGoValidator;
use App\Modules\Text\Json\Operations\JsonToGo\Services\JsonToGoService;


use App\Modules\Text\Json\Operations\GoToJson\Services\GoToJsonService;

use App\Modules\Text\Json\Operations\GoToJson\Validators\GoToJsonValidator;

use App\Modules\Text\Json\Operations\JsonToGo\DTO\JsonToGoRequest;
use App\Modules\Text\Json\Operations\JsonToCPlusPlus\DTO\JsonToCPlusPlusRequest;
use App\Modules\Text\Json\Operations\JsonToPhp\DTO\JsonToPhpRequest;
use App\Modules\Text\Json\Operations\PhpToJson\DTO\PhpToJsonRequest;
use App\Modules\Text\Json\Operations\CPlusPlusToJson\DTO\CPlusPlusToJsonRequest;
use App\Modules\Text\Json\Operations\GoToJson\DTO\GoToJsonRequest;

 use App\Modules\Text\Json\Operations\CsvToSql\CsvToSqlOperation;
  use App\Modules\Text\Json\Operations\CsvToSql\DTO\CsvToSqlRequest; 

use App\Modules\Text\Json\Operations\SqlToCsv\SqlToCsvOperation;
 use App\Modules\Text\Json\Operations\SqlToCsv\DTO\SqlToCsvRequest;

use App\Modules\Text\Json\Helpers\CsvToSqlHelper;
use App\Modules\Text\Json\Helpers\SqlToCsvHelper;
 
use App\Modules\Text\Json\Operations\CsvToSql\Services\CsvToSqlService;

use App\Modules\Text\Json\Operations\SqlToCsv\Services\SqlToCsvService;

class JsonController extends BaseApiController
{
  private JsonToBsonService $jsonToBsonService;
  private BsonToJsonService $bsonToJsonService;
  private JsonToPythonService $jsonToPythonService;
  private PythonToJsonService $pythonToJsonService;
  private JavaScriptToJsonService $jsToJsonService;

  private JsonToJavaScriptService $jsonToJavaScriptService;

private JsonToTypeScriptService $jsonToTypeScriptService;

private TypeScriptToJsonService $typeScriptToJsonService;

private JsonToCSharpService $jsonToCSharpService;

private CSharpToJsonService $cSharpToJsonService;

private KotlinToJsonService $kotlinToJsonService;
private JsonToKotlinService $jsonToKotlinService;

private JsonToPhpService $jsonToPhpService;
private PhpToJsonService $phpToJsonService;

private JsonToCPlusPlusService $jsonToCPlusPlusService;
private CPlusPlusToJsonService $cPlusPlusToJsonService;

private JsonToGoService $jsonToGoService;
private GoToJsonService $goToJsonService;

public function options()
{
    return $this->response
        ->setStatusCode(204)
        ->setHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:8081')
        ->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS')
        ->setHeader(
            'Access-Control-Allow-Headers',
            'Origin, Content-Type, Accept, Authorization, X-Requested-With'
        );
}
public function __construct()
{
    $validator = new JsonToBsonValidator();

    $helper = new JsonToBsonHelper();

    $operation = new JsonToBsonOperation(
        $validator,
        $helper
    );

    $this->jsonToBsonService = new JsonToBsonService(
        $operation
    );

    /*
     * =========================
     * BSON → JSON
     * =========================
     */

    $bsonToJsonValidator =
        new BsonToJsonValidator();

    $bsonToJsonHelper =
        new BsonToJsonHelper();

    $bsonToJsonOperation =
        new BsonToJsonOperation(
            $bsonToJsonValidator,
            $bsonToJsonHelper
        );

    $this->bsonToJsonService =
        new BsonToJsonService(
            $bsonToJsonOperation
        );

        $pythonValidator = new JsonToPythonValidator();

$pythonHelper = new JsonToPythonHelper();

$pythonOperation = new JsonToPythonOperation(
    $pythonValidator,
    $pythonHelper
);

$this->jsonToPythonService =
    new JsonToPythonService(
        $pythonOperation
    );

    $pythonToJsonValidator = new PythonToJsonValidator();

$pythonToJsonHelper = new PythonToJsonHelper();

$pythonToJsonOperation = new PythonToJsonOperation(
    $pythonToJsonValidator,
    $pythonToJsonHelper
);

$this->pythonToJsonService = new PythonToJsonService(
    $pythonToJsonOperation
);

$jsToJsonValidator =
    new JavaScriptToJsonValidator();

$jsToJsonHelper =
    new JavaScriptToJsonHelper();

$jsToJsonOperation =
    new JavaScriptToJsonOperation(
        $jsToJsonValidator,
        $jsToJsonHelper
    );

$this->jsToJsonService =
    new JavaScriptToJsonService(
        $jsToJsonOperation
    );

    // =========================
// JSON → JAVASCRIPT
// =========================

$jsonToJavaScriptValidator =
    new JsonToJavaScriptValidator();

$jsonToJavaScriptHelper =
    new JsonToJavaScriptHelper();

$jsonToJavaScriptOperation =
    new JsonToJavaScriptOperation(
        $jsonToJavaScriptValidator,
        $jsonToJavaScriptHelper
    );

$this->jsonToJavaScriptService =
    new JsonToJavaScriptService(
        $jsonToJavaScriptOperation
    );


// =========================
// JSON → TYPESCRIPT
// =========================

$jsonToTypeScriptValidator =
    new JsonToTypeScriptValidator();

$jsonToTypeScriptHelper =
    new JsonToTypeScriptHelper();

$jsonToTypeScriptOperation =
    new JsonToTypeScriptOperation(
        $jsonToTypeScriptValidator,
        $jsonToTypeScriptHelper
    );

$this->jsonToTypeScriptService =
    new JsonToTypeScriptService(
        $jsonToTypeScriptOperation
    );


// =========================
// TYPESCRIPT → JSON
// =========================

$typeScriptToJsonValidator =
    new TypeScriptToJsonValidator();

$typeScriptToJsonHelper =
    new TypeScriptToJsonHelper();

$typeScriptToJsonOperation =
    new TypeScriptToJsonOperation(
        $typeScriptToJsonValidator,
        $typeScriptToJsonHelper
    );

$this->typeScriptToJsonService =
    new TypeScriptToJsonService(
        $typeScriptToJsonOperation
    );


// =========================
// JSON → CSHARP
// =========================

$jsonToCSharpValidator =
    new JsonToCSharpValidator();

$jsonToCSharpHelper =
    new JsonToCSharpHelper();

$jsonToCSharpOperation =
    new JsonToCSharpOperation(
        $jsonToCSharpValidator,
        $jsonToCSharpHelper
    );

$this->jsonToCSharpService =
    new JsonToCSharpService(
        $jsonToCSharpOperation
    );


// =========================
// CSHARP → JSON
// =========================

$cSharpToJsonValidator =
    new CSharpToJsonValidator();

$cSharpToJsonHelper =
    new CSharpToJsonHelper();

$cSharpToJsonOperation =
    new CSharpToJsonOperation(
        $cSharpToJsonValidator,
        $cSharpToJsonHelper
    );

$this->cSharpToJsonService =
    new CSharpToJsonService(
        $cSharpToJsonOperation
    );

    $kotlinToJsonValidator = new KotlinToJsonValidator();

$kotlinToJsonHelper = new KotlinToJsonHelper();

$kotlinToJsonOperation = new KotlinToJsonOperation(
    $kotlinToJsonValidator,
    $kotlinToJsonHelper
);

$this->kotlinToJsonService = new KotlinToJsonService(
    $kotlinToJsonOperation
);

$jsonToKotlinValidator = new JsonToKotlinValidator();

$jsonToKotlinHelper = new JsonToKotlinHelper();

$jsonToKotlinOperation = new JsonToKotlinOperation(
    $jsonToKotlinValidator,
    $jsonToKotlinHelper
);

$this->jsonToKotlinService = new JsonToKotlinService(
    $jsonToKotlinOperation
);

$jsonToPhpValidator = new JsonToPhpValidator();

$jsonToPhpHelper = new JsonToPhpHelper();

$jsonToPhpOperation = new JsonToPhpOperation(
    $jsonToPhpValidator,
    $jsonToPhpHelper
);

$this->jsonToPhpService = new JsonToPhpService(
    $jsonToPhpOperation
);

$phpToJsonValidator = new PhpToJsonValidator();

$phpToJsonHelper = new PhpToJsonHelper();

$phpToJsonOperation = new PhpToJsonOperation(
    $phpToJsonValidator,
    $phpToJsonHelper
);

$this->phpToJsonService = new PhpToJsonService(
    $phpToJsonOperation
);

$cPlusPlusToJsonValidator =
    new CPlusPlusToJsonValidator();

$cPlusPlusToJsonHelper =
    new CPlusPlusToJsonHelper();

$cPlusPlusToJsonOperation =
    new CPlusPlusToJsonOperation(
        $cPlusPlusToJsonValidator,
        $cPlusPlusToJsonHelper
    );

$this->cPlusPlusToJsonService =
    new CPlusPlusToJsonService(
        $cPlusPlusToJsonOperation
    );
/*--------- json to cpp ------------------ */
$jsonToCppValidator =
    new JsonToCPlusPlusValidator();

$jsonToCppHelper =
    new JsonToCPlusPlusHelper();

$jsonToCppOperation =
    new JsonToCPlusPlusOperation(
        $jsonToCppValidator,
        $jsonToCppHelper
    );

$this->jsonToCPlusPlusService =
    new JsonToCPlusPlusService(
        $jsonToCppOperation
    );

$jsonToGoValidator = new JsonToGoValidator();

$jsonToGoHelper = new JsonToGoHelper();

$jsonToGoOperation = new JsonToGoOperation(
    $jsonToGoValidator,
    $jsonToGoHelper
);

$this->jsonToGoService = new JsonToGoService(
    $jsonToGoOperation
);

$goToJsonValidator = new GoToJsonValidator();

$goToJsonHelper = new GoToJsonHelper();

$goToJsonOperation = new GoToJsonOperation(
    $goToJsonValidator,
    $goToJsonHelper
);

$this->goToJsonService = new GoToJsonService(
    $goToJsonOperation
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
    /*
    ============================================
    GET REQUEST PAYLOAD
    ============================================
    */

    $payload =
        $this->request->getJSON(true);


    /*
    ============================================
    VALIDATE PAYLOAD
    ============================================
    */

    if (!is_array($payload)) {

        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }


    /*
    ============================================
    CREATE DTO
    ============================================
    */

    $request =
        new JsonUnescapeRequest(
            (string) (
                $payload['content'] ?? ''
            )
        );


    /*
    ============================================
    SERVICE
    ============================================
    */

    $service =
        new JsonUnescapeService();


    $result =
        $service->Unescape(
            $request
        );


    /*
    ============================================
    ERROR
    ============================================
    */

    if (!$result->success) {

        return $this->error(
            'JSON unescape failed.',
            $result->errors,
            ResponseInterface::HTTP_UNPROCESSABLE_ENTITY
        );
    }


    /*
    ============================================
    SUCCESS
    ============================================
    */

    return $this->success(
        [
            'unescapedContent' =>
                $result->unescapedContent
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
    try {

        $content = '';

        /*
         * Read JSON request body
         */
        $rawBody = $this->request->getBody();

        if (!empty($rawBody)) {

            $payload = json_decode(
                $rawBody,
                true
            );

            if (
                is_array($payload) &&
                isset($payload['content'])
            ) {
                $content = (string) $payload['content'];
            }
        }

        /*
         * Fallback for normal POST
         */
        if ($content === '') {

            $content = (string)
                $this->request->getPost('content');
        }

        /*
         * File input fallback
         */
        $file = $this->request->getFile('file');

        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {
            $content = file_get_contents(
                $file->getTempName()
            );
        }

        $content = trim($content);

        log_message(
            'error',
            'JsonToJavaClass CONTENT RECEIVED: ' .
            $content
        );

        if ($content === '') {

            throw new \InvalidArgumentException(
                'JSON content cannot be empty.'
            );
        }

        /*
         * Build dependencies
         */
        $validator =
            new JsonToJavaClassValidator();

        $helper =
            new JsonToJavaClassHelper();

        $operation =
            new JsonToJavaClassOperation(
                $validator,
                $helper
            );

        $service =
            new JsonToJavaClassService(
                $operation
            );

        $request =
            new JsonToJavaClassRequest(
                $content
            );

       $java = $service->convert($request);
       json_encode(
    $java,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
);

return $this->response
    ->setStatusCode(200)
    ->setJSON([
        'success' => true,
        'javaContent' => $java,
        'filename' => 'Root.java',
        'errors' => []
    ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToJavaClass ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'javaContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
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
            'Avro conversion failed.',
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
            ' conversion failed.',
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
    /*
    ============================================
    GET UPLOADED FILE
    ============================================
    */

    $file =
        $this->request->getFile('file');


    /*
    ============================================
    FILE MISSING
    ============================================
    */

    if (!$file) {

        return $this->error(
            'Excel file missing.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }


    /*
    ============================================
    FILE INVALID
    ============================================
    */

    if (!$file->isValid()) {

        return $this->error(
            'Uploaded file is invalid: ' .
            $file->getErrorString(),
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }


    /*
    ============================================
    DEBUG
    ============================================
    */

    log_message(
        'debug',
        'Excel file name: ' .
        $file->getName()
    );

    log_message(
        'debug',
        'Excel file temp path: ' .
        $file->getTempName()
    );

    log_message(
        'debug',
        'Excel file extension: ' .
        $file->getExtension()
    );


    /*
    ============================================
    DTO
    ============================================
    */

    $dto =
        new ExcelToJsonRequest(
            $file
        );


    /*
    ============================================
    OPERATION
    ============================================
    */

    $operation =
        new ExcelToJsonOperation();


    try {

        $result =
            $operation->execute(
                $dto
            );

    } catch (\Throwable $e) {

        log_message(
            'error',
            'Excel to JSON exception: ' .
            $e->getMessage()
        );

        log_message(
            'error',
            $e->getTraceAsString()
        );

        return $this->error(
            'Excel to JSON conversion failed: ' .
            $e->getMessage(),
            [],
            ResponseInterface::HTTP_INTERNAL_SERVER_ERROR
        );
    }


    /*
    ============================================
    OPERATION FAILED
    ============================================
    */

    if (!$result->success) {

        return $this->error(
            'JSON conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }


    /*
    ============================================
    SUCCESS
    ============================================
    */

    return $this->success(
        [
            'jsonContent' =>
                $result->jsonContent
        ],
        'JSON generated successfully.'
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

        $file =
            $this->request->getFile('file');

        if (
            !$file ||
            !$file->isValid()
        ) {

            throw new \InvalidArgumentException(
                'Please select a valid BSON file.'
            );
        }

        /*
         * BSON is binary.
         * Read raw bytes from temporary upload.
         */
        $bson =
            file_get_contents(
                $file->getTempName()
            );

        log_message(
            'error',
            'BsonToJson BSON SIZE: ' .
            strlen($bson)
        );

        /*
         * DTO
         */
        $request =
            new BsonToJsonRequest(
                $bson
            );

        /*
         * Service
         */
        $json =
            $this->bsonToJsonService
                ->convert($request);

        return $this->response->setJSON([
            'success' => true,
            'jsonContent' => $json,
            'errors' => []
        ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'BsonToJson ERROR: ' .
            $e->getMessage()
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

public function jsonToBson()
{
    try {

        $content = '';

        if ($this->request->getFile('file')) {

            $file = $this->request->getFile('file');

            if (!$file->isValid()) {
                throw new \InvalidArgumentException(
                    'Invalid JSON file.'
                );
            }

            $content = file_get_contents(
                $file->getTempName()
            );

        } else {

            $content =
                $this->request->getPost('content') ?? '';

        }

        log_message(
            'error',
            'JsonToBson CONTENT RECEIVED: ' . $content
        );

        $request = new JsonToBsonRequest(
            $content
        );

        $bson = $this->jsonToBsonService->convert(
            $request
        );

        return $this->response->setJSON([
            'success' => true,
            'bsonBase64' => base64_encode($bson),
            'filename' => 'output.bson',
            'errors' => []
        ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToBson ERROR: ' . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'success' => false,
                'bsonBase64' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

public function jsonToPython()
{
    try {

        $content = '';

        if ($this->request->getFile('file')) {

            $file = $this->request->getFile('file');

            if (!$file->isValid()) {

                throw new \InvalidArgumentException(
                    'Invalid uploaded file.'
                );
            }

            $content =
                file_get_contents(
                    $file->getTempName()
                );

        } else {

            $content =
                $this->request->getPost(
                    'content'
                ) ?? '';
        }

        log_message(
            'error',
            'JsonToPython CONTENT RECEIVED: ' .
            $content
        );

        $request =
            new JsonToPythonRequest(
                $content
            );

        $pythonContent =
            $this->jsonToPythonService
                ->convert($request);

        return $this->response->setJSON([
            'success' => true,
            'pythonContent' => $pythonContent,
            'filename' => 'output.py',
            'errors' => []
        ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToPython ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'pythonContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

public function pythonToJson()
{
    try {

        $content = '';

        /*
         * Existing textarea input
         */
        if ($this->request->getPost('content') !== null) {

            $content =
                (string) $this->request->getPost('content');

        }

        /*
         * Existing file input
         */
        $file = $this->request->getFile('file');

        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {

            $content =
                file_get_contents(
                    $file->getTempName()
                );
        }

        log_message(
            'error',
            'PythonToJson CONTENT RECEIVED: ' . $content
        );

        $request =
            new PythonToJsonRequest(
                $content
            );

        $json =
            $this->pythonToJsonService->convert(
                $request
            );

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'success' => true,
                'jsonContent' => $json,
                'filename' => 'output.json',
                'errors' => []
            ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'PythonToJson ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'jsonContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

public function jsToJson()
{
    try {

        $content = '';

        /*
         * Textarea
         */
        if (
            $this->request->getPost('content') !== null
        ) {

            $content =
                (string) $this->request->getPost(
                    'content'
                );
        }

        /*
         * File
         */
        $file =
            $this->request->getFile('file');

        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {

            $content =
                file_get_contents(
                    $file->getTempName()
                );
        }

        log_message(
            'error',
            'JsToJson CONTENT RECEIVED: ' . $content
        );

        $request =
            new JavaScriptToJsonRequest(
                $content
            );

        $json =
            $this->jsToJsonService->convert(
                $request
            );

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'success' => true,
                'jsonContent' => $json,
                'filename' => 'output.json',
                'errors' => []
            ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsToJson ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'jsonContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

public function jsonToJavaScript()
{
    try {

        $content = '';

        if ($this->request->getPost('content') !== null) {
            $content =
                (string) $this->request->getPost('content');
        }

        $file = $this->request->getFile('file');

        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {
            $content =
                file_get_contents(
                    $file->getTempName()
                );
        }

        log_message(
            'error',
            'JsonToJavaScript CONTENT RECEIVED: ' . $content
        );

        $request =
            new JsonToJavaScriptRequest($content);

        $javascript =
            $this->jsonToJavaScriptService->convert(
                $request
            );

            log_message(
    'error',
    'JSON TO JAVASCRIPT GENERATED: ' . $javascript
);

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'success' => true,
                'javascriptContent' => $javascript,
                'filename' => 'output.js',
                'errors' => []
            ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToJavaScript ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'javascriptContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

public function jsonToTypeScript()
{
    try {

        $content =
            (string) ($this->request->getPost('content') ?? '');

        $file = $this->request->getFile('file');

        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {
            $content =
                file_get_contents(
                    $file->getTempName()
                );
        }

         log_message(
            'error',
            'JsonToTypeScript CONTENT RECEIVED: ' . $content
        );

        $request =
            new JsonToTypeScriptRequest($content);

        $typescript =
            $this->jsonToTypeScriptService->convert(
                $request
            );

            log_message(
    'error',
    'JSON TO TYPESCRIPT GENERATED: ' . $typescript
);
        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'success' => true,
                'typescriptContent' => $typescript,
                'filename' => 'output.ts',
                'errors' => []
            ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToTypeScript ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'typescriptContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}
public function typeScriptToJson()
{
    try {

        $content =
            (string) ($this->request->getPost('content') ?? '');

        $file = $this->request->getFile('file');

        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {
            $content =
                file_get_contents(
                    $file->getTempName()
                );
        }

        $request =
            new TypeScriptToJsonRequest($content);

        $json =
            $this->typeScriptToJsonService->convert(
                $request
            );

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'success' => true,
                'jsonContent' => $json,
                'filename' => 'output.json',
                'errors' => []
            ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'TypeScriptToJson ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'jsonContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

public function jsonToCSharp()
{
    try {

        $content =
            (string) ($this->request->getPost('content') ?? '');

        $file = $this->request->getFile('file');

        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {
            $content =
                file_get_contents(
                    $file->getTempName()
                );
        }

         log_message(
            'error',
            'JsonToCSharp CONTENT RECEIVED: ' . $content
        );

        $request =
            new JsonToCSharpRequest($content);

        $csharp =
            $this->jsonToCSharpService->convert(
                $request
            );

            log_message(
    'error',
    'JSON TO CSHARP GENERATED: ' . $csharp
);

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'success' => true,
                'csharpContent' => $csharp,
                'filename' => 'Data.cs',
                'errors' => []
            ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToCSharp ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'csharpContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

public function cSharpToJson()
{
    try {

        $content =
            (string) ($this->request->getPost('content') ?? '');

        $file = $this->request->getFile('file');

        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {
            $content =
                file_get_contents(
                    $file->getTempName()
                );
        }

        $request =
            new CSharpToJsonRequest($content);

        $json =
            $this->cSharpToJsonService->convert(
                $request
            );

        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'success' => true,
                'jsonContent' => $json,
                'filename' => 'output.json',
                'errors' => []
            ]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'CSharpToJson ERROR: ' .
            $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'jsonContent' => '',
                'filename' => '',
                'errors' => [
                    $e->getMessage()
                ]
            ]);
    }
}

public function kotlinToJson()
{
    try {

        $payload = $this->request->getJSON(true);

        if (!is_array($payload)) {
            return $this->error(
                'Request body must be valid JSON.',
                [],
                ResponseInterface::HTTP_BAD_REQUEST
            );
        }

        $content = (string)($payload['content'] ?? '');

        log_message(
            'error',
            'KotlinToJson CONTENT RECEIVED: ' . $content
        );

        $request = new KotlinToJsonRequest(
            $content
        );

        $result = $this->kotlinToJsonService->convert($request);

return $this->response->setStatusCode(
    $result->success ? 200 : 400
)->setJSON([
    'success' => $result->success,
    'message' => $result->success
        ? 'Kotlin converted to JSON successfully.'
        : 'Kotlin conversion failed.',
    'data' => [
        'jsonContent' => $result->jsonContent,
    ],
    'errors' => $result->errors,
    'meta' => [],
]);
    } catch (\Throwable $e) {

        log_message(
            'critical',
            'KotlinToJson ERROR: ' . $e->getMessage()
        );

        return $this->error(
            $e->getMessage(),
            [$e->getMessage()],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }
}

public function jsonToKotlin()
{
    try {

        $payload = $this->request->getJSON(true);

        if (!is_array($payload)) {
            return $this->error(
                'Request body must be valid JSON.',
                [],
                ResponseInterface::HTTP_BAD_REQUEST
            );
        }

        $content = (string)($payload['content'] ?? '');

        log_message(
            'error',
            'JsonToKotlin CONTENT RECEIVED: ' . $content
        );

        $request = new JsonToKotlinRequest(
            $content
        );

       $result = $this->jsonToKotlinService->convert($request);

return $this->response->setJSON([
    'success' => $result->success,
    'message' => $result->success
        ? 'JSON converted to Kotlin successfully.'
        : 'JSON to Kotlin conversion failed.',
    'data' => [
        'kotlinContent' => $result->kotlinContent
    ],
    'errors' => $result->errors,
    'meta' => []
]);
    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToKotlin ERROR: ' . $e->getMessage()
        );

        return $this->error(
            $e->getMessage(),
            [$e->getMessage()],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }
}

public function jsonToPhp()
{
    try {

        $payload = $this->request->getJSON(true);

        if (!is_array($payload)) {
            return $this->error(
                'Request body must be valid JSON.',
                [],
                ResponseInterface::HTTP_BAD_REQUEST
            );
        }

        $content = (string)($payload['content'] ?? '');

        log_message(
            'error',
            'JsonToPhp CONTENT RECEIVED: ' . $content
        );

        $request = new JsonToPhpRequest($content);

       $result = $this->jsonToPhpService->convert($request);

return $this->response->setJSON([
    'success' => $result->success,
    'message' => $result->success
        ? 'JSON converted to PHP successfully.'
        : 'JSON to PHP conversion failed.',
    'data' => [
        'phpContent' => $result->phpContent
    ],
    'errors' => $result->errors,
    'meta' => []
]);
    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToPhp ERROR: ' . $e->getMessage()
        );

        return $this->error(
            $e->getMessage(),
            [$e->getMessage()],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }
}

public function phpToJson()
{
    try {

        $payload = $this->request->getJSON(true);

        if (!is_array($payload)) {
            return $this->error(
                'Request body must be valid JSON.',
                [],
                ResponseInterface::HTTP_BAD_REQUEST
            );
        }

        $content = (string)($payload['content'] ?? '');

        log_message(
            'error',
            'PhpToJson CONTENT RECEIVED: ' . $content
        );

        $request = new PhpToJsonRequest($content);

        $result = $this->phpToJsonService->convert($request);

return $this->response->setStatusCode(
    $result->success ? 200 : 400
)->setJSON([
    'success' => $result->success,
    'message' => $result->success
        ? 'PHP converted to JSON successfully.'
        : 'PHP conversion failed.',
    'data' => [
        'jsonContent' => $result->jsonContent,
    ],
    'errors' => $result->errors,
    'meta' => [],
]);
    } catch (\Throwable $e) {

        log_message(
            'critical',
            'PhpToJson ERROR: ' . $e->getMessage()
        );

        return $this->error(
            $e->getMessage(),
            [$e->getMessage()],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }
}

public function cPlusPlusToJson()
{
    try {

        $payload = $this->request->getJSON(true);

        if (!is_array($payload)) {
            return $this->error(
                'Request body must be valid JSON.',
                [],
                ResponseInterface::HTTP_BAD_REQUEST
            );
        }

        $content = (string)($payload['content'] ?? '');

        log_message(
            'error',
            'CPlusPlusToJson CONTENT RECEIVED: ' . $content
        );

        $request = new CPlusPlusToJsonRequest($content);

       $result = $this->cPlusPlusToJsonService->convert($request);

return $this->response->setStatusCode(
    $result->success ? 200 : 400
)->setJSON([
    'success' => $result->success,
    'message' => $result->success
        ? 'C++ converted to JSON successfully.'
        : 'C++ conversion failed.',
    'data' => [
        'jsonContent' => $result->jsonContent,
    ],
    'errors' => $result->errors,
    'meta' => [],
]);

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'CPlusPlusToJson ERROR: ' . $e->getMessage()
        );

        return $this->error(
            $e->getMessage(),
            [$e->getMessage()],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }
}

public function jsonToCPlusPlus()
{
    try {
        $body = $this->request->getJSON(true);

        $content = $body['content'] ?? '';

        log_message(
            'error',
            'JsonToCPlusPlus CONTENT RECEIVED: ' . $content
        );

        $request = new JsonToCPlusPlusRequest($content);

        $result =
            $this->jsonToCPlusPlusService->convert($request);

        return $this->response->setJSON([
            'success' => $result->success,
            'message' => $result->success
                ? 'JSON converted to C++ successfully.'
                : 'JSON to C++ conversion failed.',
            'data' => [
                'cppContent' => $result->cppContent
            ],
            'errors' => $result->errors,
            'meta' => []
        ]);
    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToCPlusPlus ERROR: ' . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null,
                'errors' => [$e->getMessage()],
                'meta' => []
            ]);
    }
}

public function goToJson()
{
    try {

        $payload = $this->request->getJSON(true);

        if (!is_array($payload)) {
            return $this->error(
                'Request body must be valid JSON.',
                [],
                ResponseInterface::HTTP_BAD_REQUEST
            );
        }

        $content = (string)($payload['content'] ?? '');

        log_message(
            'error',
            'GoToJson CONTENT RECEIVED: ' . $content
        );

        $request = new GoToJsonRequest($content);

        $result = $this->goToJsonService->convert($request);

return $this->response->setStatusCode(
    $result->success ? 200 : 400
)->setJSON([
    'success' => $result->success,
    'message' => $result->success
        ? 'Go converted to JSON successfully.'
        : 'Go conversion failed.',
    'data' => [
        'jsonContent' => $result->jsonContent,
    ],
    'errors' => $result->errors,
    'meta' => [],
]);
    } catch (\Throwable $e) {

        log_message(
            'critical',
            'GoToJson ERROR: ' . $e->getMessage()
        );

        return $this->error(
            $e->getMessage(),
            [$e->getMessage()],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }
}

public function jsonToGo()
{
    $payload = $this->request->getJSON(true);

    if (!is_array($payload)) {
        return $this->error(
            'Request body must be valid JSON.',
            [],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }

    $content = trim((string)($payload['content'] ?? ''));

    if ($content === '') {
        return $this->error(
            'JSON content cannot be empty.',
            ['JSON content cannot be empty.'],
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }

    try {
        $requestDto = new JsonToGoRequest(
            content: $content
        );

        $result = $this->jsonToGoService->convert($requestDto);

        if (!$result->success) {
            return $this->error(
                'JSON to Go conversion failed.',
                $result->errors,
                ResponseInterface::HTTP_BAD_REQUEST
            );
        }

        return $this->success(
            [
                'goContent' => $result->goContent,
                'filename' => $result->filename ?? 'Data.go'
            ],
            'JSON converted to Go successfully.'
        );

    } catch (\Throwable $e) {

        log_message(
            'critical',
            'JsonToGo ERROR: ' . $e->getMessage()
        );

        return $this->error(
            $e->getMessage(),
            [$e->getMessage()],
            ResponseInterface::HTTP_INTERNAL_SERVER_ERROR
        );
    }
}

public function csvToSql(): ResponseInterface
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

    $request =
        new \App\Modules\Text\Json\Operations\CsvToSql\DTO\CsvToSqlRequest(
            (string) ($payload['content'] ?? '')
        );

    $service =
        new \App\Modules\Text\Json\Operations\CsvToSql\Services\CsvToSqlService();

    $result =
        $service->convert($request);

    if (!$result->success) {

        return $this->error(
            'CSV to SQL conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }

    return $this->success(
        [
            'sqlContent' =>
                $result->sqlContent
        ],
        'SQL generated successfully.'
    );
}

public function sqlToCsv(): ResponseInterface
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

    $request =
        new \App\Modules\Text\Json\Operations\SqlToCsv\DTO\SqlToCsvRequest(
            (string) ($payload['content'] ?? '')
        );

    $service =
        new \App\Modules\Text\Json\Operations\SqlToCsv\Services\SqlToCsvService();

    $result =
        $service->convert($request);

    if (!$result->success) {

        return $this->error(
            'SQL to CSV conversion failed.',
            $result->errors,
            ResponseInterface::HTTP_BAD_REQUEST
        );
    }

    return $this->success(
        [
            'csvContent' =>
                $result->csvContent
        ],
        'CSV generated successfully.'
    );
}

}