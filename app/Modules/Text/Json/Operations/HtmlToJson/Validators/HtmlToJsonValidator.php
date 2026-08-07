<?php

namespace App\Modules\Text\Json\Operations\HtmlToJson\Validators;

class HtmlToJsonValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        $content = trim($content);

        if ($content === '') {

            $errors[] = 'Html content cannot be empty.';

            return $errors;
        }

        $lines = preg_split("/\r\n|\n|\r/", $content);

       if (count($lines) < 2) {

    throw new \RuntimeException(
        'Html must contain at least one data row.'
    );

}

        // $headers = str_getHtml($lines[0]);

        // if (empty($headers)) {

        //     $errors[] = 'Html header is missing.';
        // }

        return $errors;
    }
}