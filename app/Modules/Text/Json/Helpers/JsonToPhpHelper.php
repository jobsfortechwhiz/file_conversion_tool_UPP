<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToPhpHelper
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
                'JSON must contain an object.'
            );
        }

        $code = "<?php\n\n";
        $code .= "\$data = [\n";

        foreach ($data as $key => $value) {
            $code .= "    "
                . var_export((string) $key, true)
                . " => "
                . $this->convertValue($value, 1)
                . ",\n";
        }

        $code .= "];\n";

        return $code;
    }

    private function convertValue($value, int $level = 0): string
    {
        if (is_string($value)) {
            return var_export($value, true);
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

        if (is_array($value)) {
            $indent = str_repeat('    ', $level);
            $childIndent = str_repeat('    ', $level + 1);

            $result = "[\n";

            foreach ($value as $key => $item) {
                $result .= $childIndent;

                if (!is_int($key)) {
                    $result .= var_export((string) $key, true) . " => ";
                }

                $result .= $this->convertValue(
                    $item,
                    $level + 1
                );

                $result .= ",\n";
            }

            $result .= $indent . "]";

            return $result;
        }

        return 'null';
    }
}