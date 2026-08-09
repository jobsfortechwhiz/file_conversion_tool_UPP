<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToJavaClassHelper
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

        if (!is_array($data)) {
            throw new \InvalidArgumentException(
                'JSON root must be an object.'
            );
        }

        $fields = [];
        $initializers = [];

        foreach ($data as $key => $value) {

            $fieldName = $this->toJavaFieldName((string) $key);
            $type = $this->getJavaType($value);

            $fields[] =
                '    public ' .
                $type .
                ' ' .
                $fieldName .
                ';';

            $initializers[] =
                $this->getJavaInitializer(
                    $fieldName,
                    $value
                );
        }

        $output = "import java.util.*;\n\n";

        $output .= "public class Root {\n\n";

        $output .= implode("\n", $fields);

        $output .= "\n\n";

        $output .= "    public Root() {\n";

        foreach ($initializers as $initializer) {
            $output .=
                "        " .
                $initializer .
                "\n";
        }

        $output .= "    }\n";

        $output .= "\n}\n";

        return $output;
    }

    private function getJavaType($value): string
    {
        if (is_string($value)) {
            return 'String';
        }

        if (is_int($value)) {
            return 'int';
        }

        if (is_float($value)) {
            return 'double';
        }

        if (is_bool($value)) {
            return 'boolean';
        }

        if ($value === null) {
            return 'Object';
        }

        if (is_array($value)) {

            if ($value === []) {
                return 'List<Object>';
            }

            if ($this->isSequentialArray($value)) {

                $itemType = $this->getArrayItemType($value);

                return 'List<' . $itemType . '>';
            }

            return 'Map<String, Object>';
        }

        return 'Object';
    }

    private function getArrayItemType(array $value): string
    {
        $types = [];

        foreach ($value as $item) {
            $types[] = $this->getJavaType($item);
        }

        $types = array_unique($types);

        if (count($types) === 1) {
            return $types[0];
        }

        return 'Object';
    }

    private function getJavaInitializer(
        string $fieldName,
        $value
    ): string {

        if (is_string($value)) {

            return
                'this.' .
                $fieldName .
                ' = "' .
                $this->escapeJavaString($value) .
                '";';
        }

        if (is_int($value)) {

            return
                'this.' .
                $fieldName .
                ' = ' .
                $value .
                ';';
        }

        if (is_float($value)) {

            return
                'this.' .
                $fieldName .
                ' = ' .
                $value .
                ';';
        }

        if (is_bool($value)) {

            return
                'this.' .
                $fieldName .
                ' = ' .
                ($value ? 'true' : 'false') .
                ';';
        }

        if ($value === null) {

            return
                'this.' .
                $fieldName .
                ' = null;';
        }

        if (is_array($value)) {

            if ($this->isSequentialArray($value)) {

                $items = [];

                foreach ($value as $item) {

                    $items[] =
                        $this->getJavaLiteral($item);
                }

                return
                    'this.' .
                    $fieldName .
                    ' = new ArrayList<>(Arrays.asList(' .
                    implode(', ', $items) .
                    '));';
            }

            return
                'this.' .
                $fieldName .
                ' = new HashMap<>();';
        }

        return
            'this.' .
            $fieldName .
            ' = null;';
    }

    private function getJavaLiteral($value): string
    {
        if (is_string($value)) {

            return
                '"' .
                $this->escapeJavaString($value) .
                '"';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if ($value === null) {
            return 'null';
        }

        return 'null';
    }

    private function toJavaFieldName(string $name): string
    {
        $name = preg_replace(
            '/[^a-zA-Z0-9_]/',
            '_',
            $name
        );

        if ($name === '') {
            $name = 'value';
        }

        if (preg_match('/^[0-9]/', $name)) {
            $name = '_' . $name;
        }

        return $name;
    }

    private function escapeJavaString(string $value): string
    {
        return str_replace(
            [
                '\\',
                '"',
                "\n",
                "\r",
                "\t"
            ],
            [
                '\\\\',
                '\\"',
                '\\n',
                '\\r',
                '\\t'
            ],
            $value
        );
    }

    private function isSequentialArray(array $value): bool
    {
        return array_keys($value) ===
            range(0, count($value) - 1);
    }
}