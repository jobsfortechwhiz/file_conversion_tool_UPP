<?php

namespace App\Modules\Text\Json\Operations\IniToJson\Validators;

class IniToJsonValidator
{

    /**
     * Validate INI
     *
     * @return string[]
     */

    public function validate(
        string $content
    ): array
    {

        $errors = [];

        if (trim($content) === '') {

            $errors[] = 'INI cannot be empty.';

            return $errors;

        }

        /*
        parse_ini_string()
        returns false
        if syntax invalid
        */

        $parsed = @parse_ini_string(

            $content,

            true,

            INI_SCANNER_TYPED

        );

        if ($parsed === false) {

            $errors[] = 'Invalid INI syntax.';

        }

        return $errors;

    }

}