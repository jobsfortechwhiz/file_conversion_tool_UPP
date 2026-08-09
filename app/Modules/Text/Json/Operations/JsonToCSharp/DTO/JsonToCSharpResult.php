<?php
namespace App\Modules\Text\Json\Operations\JsonToCSharp\DTO;

class JsonToCSharpResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $javaCode,

        public readonly array $errors = []

    ) {}

}