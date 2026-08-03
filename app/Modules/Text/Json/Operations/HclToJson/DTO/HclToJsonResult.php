<?php
namespace App\Modules\Text\Json\Operations\HclToJson\DTO;

class HclToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}