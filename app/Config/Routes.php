<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('api/v1', static function ($routes) {

    $routes->group('text', static function ($routes) {

        $routes->get('/', 'Api\Text\JsonController::index');

        // FORMAT
        $routes->options('json/format', static function () {
            return service('response');
        });

        $routes->post(
            'json/format',
            'Api\Text\JsonController::format'
        );

        // MINIFY
        $routes->options('json/minify', static function () {
            return service('response');
        });

        $routes->post(
            'json/minify',
            'Api\Text\JsonController::minify'
        );

        $routes->options(
    'json/validate',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/validate',
    'Api\Text\JsonController::validateJson'
);

 $routes->options(
    'json/escape',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/escape',
    'Api\Text\JsonController::escapeJson'
);

$routes->options(
    'json/unescape',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/unescape',
    'Api\Text\JsonController::UnescapeJson'
);

$routes->options('json/sort-keys', static function () {
    return service('response');
});

$routes->post(
    'json/sort-keys',
    'Api\Text\JsonController::sortKeys'
);

$routes->options('json/remove-duplicate-keys', static function () {
    return service('response');
});

$routes->post(
    'json/remove-duplicate-keys',
    'Api\Text\JsonController::removeDuplicateKeys'
);

$routes->options(
    'json/flatten',
    static function () {
        return service('response');
    }
);

$routes->post(

    'json/flatten',

    'Api\Text\JsonController::flatten'

);

$routes->options(
    'json/unflatten',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/unflatten',
    'Api\Text\JsonController::unflatten'
);
   
$routes->options(
'json/json-to-csv',
static function(){

return service('response');

});

$routes->post(

'json/json-to-csv',

'Api\Text\JsonController::jsonToCsv'

);

$routes->options(
    'json/csv-to-json',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/csv-to-json',
    'Api\Text\JsonController::csvToJson'
);

$routes->options(
'json/diff',
static fn()=>service('response')
);

$routes->post(

'json/diff',

'Api\Text\JsonController::diff'

);

$routes->options(
    'json/diff',
    static fn() => service('response')
);

$routes->post(
    'json/diff',
    'Api\Text\JsonController::diff'
);

$routes->options(
'json/patch',
static fn()=>service('response')
);

$routes->post(

'json/patch',

'Api\Text\JsonController::patch'

);

$routes->options(

    'json/merge-patch',

    static fn()=>service('response')

);

$routes->post(

    'json/merge-patch',

    'Api\Text\JsonController::mergePatch'

);
$routes->options(

    'json/merge',

    static fn()=>service('response')

);
$routes->post(
    'json/merge',
    'Api\Text\JsonController::merge'
);
$routes->options(
    'json/json-to-xml',
    static fn() => service('response')
);

$routes->options(
    'json/xml-to-json',
    static fn() => service('response')
);
$routes->post(
    'json/json-to-xml',
    'Api\Text\JsonController::jsonToXml'
);

$routes->post(
    'json/xml-to-json',
    'Api\Text\JsonController::xmlToJson'
);

$routes->post(
'json/json-to-yaml',
'Api\Text\JsonController::jsonToYaml'
);

$routes->post(
'json/yaml-to-json',
'Api\Text\JsonController::yamlToJson'
);

$routes->post(
'json/json-to-java-class',
'Api\Text\JsonController::jsonToJavaClass'
);

$routes->options(
'json/json-to-yaml',
static fn()=>service('response')
);

$routes->options(
'json/yaml-to-json',
static fn()=>service('response')
);

$routes->options(
'json/json-to-java-class',
static fn()=>service('response')
);

$routes->options(

'json/java-class-to-json',

static fn()=>service('response')

);

$routes->post(

'json/java-class-to-json',

'Api\Text\JsonController::javaClassToJson'

);

$routes->options(
    'json/json-to-avro',
    static fn()=>service('response')
);

$routes->post(
    'json/json-to-avro',
    'Api\Text\JsonController::jsonToAvro'
);

$routes->options(
    'json/avro-to-json',
    static fn()=>service('response')
);

$routes->post(
    'json/avro-to-json',
    'Api\Text\JsonController::avroToJson'
);

$routes->options(
    'json/json-to-base64',
    static fn()=>service('response')
);

$routes->post(
    'json/json-to-base64',
    'Api\Text\JsonController::jsonToBase64'
);

$routes->options(
    'json/base64-to-json',
    static fn()=>service('response')
);

$routes->post(
    'json/base64-to-json',
    'Api\Text\JsonController::base64ToJson'
);

$routes->options(
    'json/json-to-sql',
    static fn()=>service('response')
);

$routes->post(
    'json/json-to-sql',
    'Api\Text\JsonController::JsonToSql'
);

$routes->options(
    'json/sql-to-json',
    static fn()=>service('response')
);

$routes->post(
    'json/sql-to-json',
    'Api\Text\JsonController::sqlToJson'
);
$routes->options(
    'json/json-to-properties',
    static fn()=>service('response')
);
$routes->options(
    'json/properties-to-json',
    static fn()=>service('response')
);
$routes->post(
    'json/json-to-properties',
    'Api\Text\JsonController::jsonToProperties'
);

$routes->post(
    'json/properties-to-json',
    'Api\Text\JsonController::propertiesToJson'
);

$routes->options(
    'json/json-to-ini',
    static fn()=>service('response')
);
$routes->options(
    'json/ini-to-json',
    static fn()=>service('response')
);
$routes->post(

    'json/json-to-ini',

    'Api\Text\JsonController::jsonToIni',

    ['filter'=>'cors']

);

$routes->post(

    'json/ini-to-json',

    'Api\Text\JsonController::iniToJson',

    ['filter'=>'cors']

);

$routes->post(

    "json/json-to-hcl",

    "Api\Text\JsonController::jsonToHcl",

    ["filter"=>"cors"]

);

$routes->options(

    "json/json-to-hcl",

    static fn()=>service("response")

);

$routes->post(

    "json/hcl-to-json",

    "Api\Text\JsonController::hclToJson",

    ["filter"=>"cors"]

);

$routes->options(

    "json/hcl-to-json",

    static fn()=>service("response")

);

$routes->post(

    "json/json-to-graphql",

    "Api\Text\JsonController::jsonToGraphql",

    ["filter"=>"cors"]

);

$routes->options(

    "json/json-to-graphql",

    static fn()=>service("response")

);

$routes->post(

    "json/graphql-to-json",

    "Api\Text\JsonController::graphqlToJson",

    ["filter"=>"cors"]

);

$routes->options(

    "json/graphql-to-json",

    static fn()=>service("response")

);

$routes->post(

    "json/json-to-excel",

    "Api\Text\JsonController::jsonToExcel",

    ["filter"=>"cors"]

);

$routes->options(

    "json/json-to-excel",

    static fn()=>service("response")

);

$routes->post(

    "json/excel-to-json",

    "Api\Text\JsonController::excelToJson",

    ["filter"=>"cors"]

);

$routes->options(

    "json/excel-to-json",

    static fn()=>service("response")

);

$routes->post(

    "json/json-to-tsv",

    "Api\Text\JsonController::jsonToTsv",

    ["filter"=>"cors"]

);

$routes->options(

    "json/json-to-tsv",

    static fn()=>service("response")

);

$routes->post(

    "json/json-to-markdown",

    "Api\Text\JsonController::jsonToMarkdown",

    ["filter"=>"cors"]

);

$routes->options(

    "json/json-to-markdown",

    static fn()=>service("response")

);


$routes->post(

    "json/json-to-html",

    "Api\Text\JsonController::jsonToHtml",

    ["filter"=>"cors"]

);

$routes->options(

    "json/json-to-html",

    static fn()=>service("response")

);

$routes->options(

    "json/tsv-to-json",

    static fn()=>service("response")

);

$routes->post(

    'json/tsv-to-json',

    'Api\Text\JsonController::tsvToJson'

);

$routes->options(

    "json/markdown-to-json",

    static fn()=>service("response")

);

$routes->post(

    'json/markdown-to-json',

    'Api\Text\JsonController::markdownToJson'

);

$routes->options(

    "json/html-to-json",

    static fn()=>service("response")

);

$routes->post(
    'json/html-to-json',
    'Api\Text\JsonController::htmlToJson'
);

$routes->post(
    'json/bson-to-json',
    'Api\Text\JsonController::bsonToJson'
);
$routes->options(

    "json/bson-to-json",

    static fn()=>service("response")

);
$routes->options(

    "json/json-to-bson",

    static fn()=>service("response")

);

$routes->post(
    'json/json-to-bson',
    'Api\Text\JsonController::jsonToBson'
);
$routes->options(
    'json/json-to-python',
    static fn()=>service("response")

);
$routes->post(
    'json/json-to-python',
    'Api\Text\JsonController::jsonToPython'
);

$routes->options(
   'json/python-to-json',
    static fn()=>service("response")

);
$routes->post(
    'json/python-to-json',
    'Api\Text\JsonController::pythonToJson'
);

$routes->options(
     'json/javascript-to-json',
    static fn()=>service("response")

);
$routes->post(
    'json/javascript-to-json',
    'Api\Text\JsonController::jsToJson'
);

$routes->post(
    'json/json-to-javascript',
    'Api\Text\JsonController::jsonToJavaScript'
);

$routes->post(
    'json/json-to-typescript',
    'Api\Text\JsonController::jsonToTypeScript'
);

$routes->post(
    'json/typescript-to-json',
    'Api\Text\JsonController::typeScriptToJson'
);

$routes->post(
    'json/json-to-csharp',
    'Api\Text\JsonController::jsonToCSharp'
);

$routes->post(
    'json/csharp-to-json',
    'Api\Text\JsonController::cSharpToJson'
);

$routes->post(
    'json/json-to-php',
    'Api\Text\JsonController::jsonToPhp'
);

$routes->post(
    'json/php-to-json',
    'Api\Text\JsonController::phpToJson'
);

$routes->post(
    'json/json-to-cplusplus',
    'Api\Text\JsonController::jsonToCPlusPlus'
);

$routes->post(
    'json/cplusplus-to-json',
    'Api\Text\JsonController::cPlusPlusToJson'
);

$routes->post(
    'json/json-to-go',
    'Api\Text\JsonController::jsonToGo'
);

$routes->post(
    'json/go-to-json',
    'Api\Text\JsonController::goToJson'
);

$routes->post(
    'json/json-to-kotlin',
    'Api\Text\JsonController::jsonToKotlin'
);

$routes->post(
    'json/kotlin-to-json',
    'Api\Text\JsonController::kotlinToJson'
);
$routes->options(
      'json/json-to-php',
    static fn()=>service("response")

);
$routes->options(
    'json/php-to-json',
    static fn()=>service("response")

);
$routes->options(
     'json/json-to-cplusplus',
    static fn()=>service("response")

);
$routes->options(
      'json/cplusplus-to-json',
    static fn()=>service("response")

);
$routes->options(
     'json/json-to-go',
    static fn()=>service("response")

);
$routes->options(
      'json/go-to-json',
    static fn()=>service("response")

);
$routes->options(
     'json/json-to-kotlin',
    static fn()=>service("response")

);
$routes->options(
     'json/kotlin-to-json',
    static fn()=>service("response")

);

$routes->post(
    'json/csv-to-sql',
    'Api\Text\JsonController::csvToSql',
    ['filter' => 'cors']
);

$routes->options(
    'json/csv-to-sql',
    static fn() => service('response')
);

$routes->post(
    'json/sql-to-csv',
    'Api\Text\JsonController::sqlToCsv',
    ['filter' => 'cors']
);

$routes->options(
    'json/sql-to-csv',
    static fn() => service('response')
);
$routes->options('api/v1/text/json/(:any)', 'Api\Text\JsonController::options');
});

});

/*
|--------------------------------------------------------------------------
| API v1
|--------------------------------------------------------------------------


$routes->group('api/v1', static function ($routes) {

    $routes->get('/', 'Api\ProcessController::index');

    $routes->get(
    'api/process',
    'Api\ProcessController::index'
);
    $routes->options(
    'json/minify',
    static function () {
        return service('response');
    }
);

$routes->post(
    'json/minify',
    'Api\Text\JsonController::minify'
);

});

*/



