<?php
namespace App\Modules\Text\Json\Operations\JsonToMarkdown\DTO;

class JsonToMarkdownResult
{

    public bool $success;

    public string $zipPath;

    public array $errors;

    public function __construct(

        bool $success,

        string $zipPath,

        array $errors=[]

    ){

        $this->success = $success;

        $this->zipPath = $zipPath;

        $this->errors = $errors;

    }

}