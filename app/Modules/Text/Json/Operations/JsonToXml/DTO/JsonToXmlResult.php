<?php
namespace App\Modules\Text\Json\Operations\JsonToXml\DTO;

class JsonToXmlResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $xmlContent,

        public readonly array $errors = []

    ) {}

}