<?php
namespace App\Modules\Text\Json\Operations\YamlToJson\DTO;

class YamlToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}