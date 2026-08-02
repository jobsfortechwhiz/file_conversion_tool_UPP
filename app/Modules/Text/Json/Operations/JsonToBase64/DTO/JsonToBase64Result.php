<?php
namespace App\Modules\Text\Json\Operations\JsonToBase64\DTO;

class JsonToBase64Result
{
    public function __construct(

        public readonly bool $success,

        public readonly string $Base64Content,

        public readonly array $errors=[]

    ) {}

}