<?php
namespace App\Modules\Text\Json\Operations\Base64ToJson\DTO;

class Base64ToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}