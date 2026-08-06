<?php

namespace App\Modules\Text\Json\Common\Tabular;

abstract class AbstractTableParser
{

    abstract protected function parseFile(
        string $file
    ): array;

    public function parse(
        string $folder
    ): array
    {

        $tables = [];

        foreach (glob($folder . "/*") as $file) {

            if (!is_file($file)) {
                continue;
            }

            $name = pathinfo(

                $file,

                PATHINFO_FILENAME

            );

            $tables[$name] =

                $this->parseFile($file);

        }

        return $tables;

    }

}