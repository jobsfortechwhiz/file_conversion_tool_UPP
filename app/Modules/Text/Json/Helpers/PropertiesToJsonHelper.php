<?php

namespace App\Modules\Text\Json\Helpers;

class PropertiesToJsonHelper
{
    public function convert(string $text): array
    {
        $result = [];

        $lines = preg_split(

            '/\r\n|\r|\n/',

            $text

        );

        foreach ($lines as $line) {

            $line = trim($line);

            if (

                $line == ''

                ||

                str_starts_with($line,'#')

            ) {

                continue;

            }

            [$key,$value] =

                explode(

                    '=',

                    $line,

                    2

                );

            $this->assign(

                $result,

                trim($key),

                trim($value)

            );

        }

        return $result;
    }

    private function assign(

        array &$array,

        string $path,

        mixed $value

    ): void {

        $parts = explode(

            '.',

            $path

        );

        $ref = &$array;

        foreach ($parts as $part) {

            if (

                !isset($ref[$part])

                ||

                !is_array($ref[$part])

            ) {

                $ref[$part] = [];

            }

            $ref = &$ref[$part];

        }

        if (

            is_numeric($value)

        ) {

            $value += 0;

        }

        elseif (

            strtolower($value)=='true'

        ) {

            $value = true;

        }

        elseif (

            strtolower($value)=='false'

        ) {

            $value = false;

        }

        $ref = $value;
    }

}