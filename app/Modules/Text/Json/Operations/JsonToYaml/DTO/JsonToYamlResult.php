<?php
namespace App\Modules\Text\Json\Operations\JsonToYaml\DTO;

class JsonToYamlResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $yamlContent,

        public readonly array $errors = []

    ) {}

}