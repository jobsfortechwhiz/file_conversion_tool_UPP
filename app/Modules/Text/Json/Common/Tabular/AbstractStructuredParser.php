<?php

namespace App\Modules\Text\Json\Common\Tabular;

abstract class AbstractStructuredParser
    extends AbstractTableParser
{

    abstract protected function extractRows(
        string $file
    ): array;

    protected function parseFile(
        string $file
    ): array
    {

        return $this->extractRows($file);

    }

}