<?php

namespace App\Modules\Text\Json\Operations\MarkdownToJson\Validators;

class MarkdownToJsonValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        $content = trim($content);

        if ($content === '') {

            $errors[] = 'Markdown content cannot be empty.';

            return $errors;
        }

        $lines = preg_split("/\r\n|\n|\r/", $content);

       if (count($lines) < 2) {

    throw new \RuntimeException(
        'Markdown must contain at least one data row.'
    );

}

        // $headers = str_getMarkdown($lines[0]);

        // if (empty($headers)) {

        //     $errors[] = 'Markdown header is missing.';
        // }

        return $errors;
    }
}