<?php
namespace App\Modules\Text\Json\Operations\JsonToProperties\DTO;

class JsonToPropertiesResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $propertiesContent,

        public readonly array $errors=[]

    ) {}

}