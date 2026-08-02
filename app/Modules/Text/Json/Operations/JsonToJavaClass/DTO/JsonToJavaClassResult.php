<?php
namespace App\Modules\Text\Json\Operations\JsonToJavaClass\DTO;

class JsonToJavaClassResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $javaCode,

        public readonly array $errors = []

    ) {}

}