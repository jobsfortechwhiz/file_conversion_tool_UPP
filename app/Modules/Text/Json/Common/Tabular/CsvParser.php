<?php

namespace App\Modules\Text\Json\Common\Tabular;

use App\Modules\Text\Json\Common\Reverse\TableParserInterface;

class CsvParser
    extends AbstractDelimitedParser
    implements TableParserInterface
{
    protected function delimiter(): string
    {
        return ",";
    }
}