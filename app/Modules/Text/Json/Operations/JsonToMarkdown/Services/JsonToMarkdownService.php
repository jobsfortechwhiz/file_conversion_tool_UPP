<?php

namespace App\Modules\Text\Json\Operations\JsonToMarkdown\Services;

use App\Modules\Text\Json\Operations\JsonToMarkdown\JsonToMarkdownOperation;
use App\Modules\Text\Json\Operations\JsonToMarkdown\DTO\JsonToMarkdownRequest;
use App\Modules\Text\Json\Operations\JsonToMarkdown\DTO\JsonToMarkdownResult;

class JsonToMarkdownService
{
    private JsonToMarkdownOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToMarkdownOperation();
    }

    public function convert(
        JsonToMarkdownRequest $request
    ): JsonToMarkdownResult
    {
        return $this->operation->execute($request);
    }
}