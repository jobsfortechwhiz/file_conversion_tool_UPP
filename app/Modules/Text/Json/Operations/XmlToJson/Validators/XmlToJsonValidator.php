<?php

namespace App\Modules\Text\Json\Operations\XmlToJson\Validators;

class XmlToJsonValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        if (trim($content) === '') {

            $errors[] = 'XML content cannot be empty.';

            return $errors;
        }

        libxml_use_internal_errors(true);

        $xml = simplexml_load_string(
            $content,
            "SimpleXMLElement",
            LIBXML_NOCDATA
        );

        if ($xml === false) {

            foreach (libxml_get_errors() as $error) {

                $errors[] = trim($error->message);

            }

            libxml_clear_errors();
        }

        return $errors;
    }
}