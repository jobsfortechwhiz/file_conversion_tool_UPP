<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToJavaScriptHelper
{
    public function convert(string $json): string
    {
        $json = trim($json);

        if ($json === '') {
            throw new \InvalidArgumentException(
                'JSON content cannot be empty.'
            );
        }

        $data = json_decode(
            $json,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return "const data = " .
            json_encode(
                $data,
                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_SLASHES |
                JSON_UNESCAPED_UNICODE
            ) .
            ";";
    }
}