<?php
namespace App\Modules\Text\Json\Operations\JsonToJavaScript\DTO;

class JsonToJavaScriptResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $javaCode,

        public readonly array $errors = []

    ) {}

}