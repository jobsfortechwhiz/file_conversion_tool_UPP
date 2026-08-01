<?php

//namespace App\Modules\Text\Json\Operations\RemoveDuplicateKeys\Helpers;
namespace App\Modules\Text\Json\Helpers;

class JsonDuplicateKeyHelper
{
  public function removeDuplicateKeys(string $json): string
{
    $index = 0;

    return $this->parseValue($json, $index);
}

    private function skipWhitespace(string $json, int &$i): void
{
    $length = strlen($json);

    while (
        $i < $length &&
        ctype_space($json[$i])
    ) {
        $i++;
    }
}

private function parseString(
    string $json,
    int &$i
): string
{
    $result = '';

    $i++;      // skip opening "

    $length = strlen($json);

    while ($i < $length) {

        $char = $json[$i];

        if ($char === '\\') {

            $result .= $char;

            $i++;

            if ($i < $length) {

                $result .= $json[$i];

            }

        }

        elseif ($char === '"') {

            $i++;

            break;

        }

        else {

            $result .= $char;

        }

        $i++;

    }

    return $result;
}
private function parseObject(
    string $json,
    int &$i
): string
{
    $result = [];

    $i++; // Skip {

    $this->skipWhitespace($json, $i);

    while ($i < strlen($json)) {

        /*
        |--------------------------
        | End of object
        |--------------------------
        */

        if ($json[$i] === '}') {

            $i++;

            break;

        }

        /*
        |--------------------------
        | Read Key
        |--------------------------
        */

        $key = $this->parseString($json, $i);

        $this->skipWhitespace($json, $i);

        /*
        |--------------------------
        | Skip :
        |--------------------------
        */

        if ($json[$i] === ':') {

            $i++;

        }

        /*
        |--------------------------
        | Read Value
        |--------------------------
        */

        $value = $this->parseValue($json, $i);

        /*
        |--------------------------
        | Keep LAST occurrence
        |--------------------------
        */

        $result[$key] = $value;

        $this->skipWhitespace($json, $i);

        /*
        |--------------------------
        | Skip comma
        |--------------------------
        */

        if ($i < strlen($json) && $json[$i] === ',') {

            $i++;

            $this->skipWhitespace($json, $i);

        }

    }

    /*
    |--------------------------
    | Rebuild object
    |--------------------------
    */

    $output = '{';

    $first = true;

    foreach ($result as $key => $value) {

        if (!$first) {

            $output .= ',';

        }

        $first = false;

        $output .= '"' . addslashes($key) . '":' . $value;

    }

    $output .= '}';

    return $output;
}
private function parseValue(
    string $json,
    int &$i
): string
{
    $this->skipWhitespace($json, $i);

    $length = strlen($json);

    if ($i >= $length) {
        return '';
    }

    $char = $json[$i];

    /*
    |----------------------------------------
    | Object
    |----------------------------------------
    */

    if ($char === '{') {

        return $this->parseObject($json, $i);

    }

    /*
    |----------------------------------------
    | Array
    |----------------------------------------
    */

    if ($char === '[') {

        return $this->parseArray($json, $i);

    }

    /*
    |----------------------------------------
    | String
    |----------------------------------------
    */

    if ($char === '"') {

        $value = $this->parseString($json, $i);

        return '"' . $value . '"';

    }

    /*
    |----------------------------------------
    | Number / Boolean / Null
    |----------------------------------------
    */

    $start = $i;

    while (

        $i < $length &&

        !in_array(

            $json[$i],

            [',', '}', ']']

        )

    ) {

        $i++;

    }

    return trim(

        substr(

            $json,

            $start,

            $i - $start

        )

    );
}

private function parseArray(
    string $json,
    int &$i
): string
{
    $items = [];

    $i++; // Skip [

    $this->skipWhitespace($json, $i);

    while ($i < strlen($json)) {

        /*
        |----------------------------------
        | End of array
        |----------------------------------
        */

        if ($json[$i] === ']') {

            $i++;

            break;

        }

        /*
        |----------------------------------
        | Read array element
        |----------------------------------
        */

        $items[] = $this->parseValue($json, $i);

        $this->skipWhitespace($json, $i);

        /*
        |----------------------------------
        | Skip comma
        |----------------------------------
        */

        if (

            $i < strlen($json)

            &&

            $json[$i] === ','

        ) {

            $i++;

            $this->skipWhitespace($json, $i);

        }

    }

    return '[' . implode(',', $items) . ']';
}
}