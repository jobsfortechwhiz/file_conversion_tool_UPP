<?php

namespace App\Modules\Text\Json\Operations\SortKeys;

use App\Modules\Text\Json\Operations\SortKeys\DTO\JsonSortKeysRequest;

use App\Modules\Text\Json\Operations\SortKeys\DTO\JsonSortKeysResult;

use App\Modules\Text\Json\Operations\SortKeys\Validators\JsonSortKeysValidator;

//use App\Modules\Shared\Helpers\JsonTraversalHelper;
use App\Modules\Text\Json\Helpers\JsonTraversalHelper;
class JsonSortKeysOperation 
{
  private JsonSortKeysValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonSortKeysValidator();
    }

   public function execute(
    JsonSortKeysRequest $request
): JsonSortKeysResult
    {
        log_message('debug', '==============================');
    log_message('debug', 'CONTENT RECEIVED:');
    log_message('debug', $request->content);

        $errors = $this->validator->validate($request->content);

         log_message('debug', 'VALIDATOR ERRORS:');
    log_message('debug', json_encode($errors));

        if (! empty($errors)) {
           return new JsonSortKeysResult(
                success: false,
               sortedContent: '',
                errors: $errors
            );
        }

       $decoded = json_decode($request->content, true);

$helper = new JsonTraversalHelper();

$sortedArray = $helper->sortKeys($decoded);

$sorted = json_encode(

    $sortedArray,

    JSON_PRETTY_PRINT
    | JSON_UNESCAPED_UNICODE
    | JSON_UNESCAPED_SLASHES

);

        return new JsonSortKeysResult(
            success: true,
          sortedContent:   $sorted,
            errors: []
        );
    }
}