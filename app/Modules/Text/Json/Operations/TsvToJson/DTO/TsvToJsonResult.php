<?php

namespace App\Modules\Text\Json\Operations\TsvToJson\DTO;

class TsvToJsonResult
{

    public bool $success;

    public string $json;

    public array $errors;

    public function __construct(
        bool $success,
        string $json,
        array $errors=[]
    ){

        $this->success = $success;

        $this->json = $json;

        $this->errors = $errors;

    }

}