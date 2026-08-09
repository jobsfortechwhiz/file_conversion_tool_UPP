<?php
namespace App\Modules\Text\Json\Operations\JsonToTypeScript\DTO;

class JsonToTypeScriptResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $javaCode,

        public readonly array $errors = []

    ) {}

}