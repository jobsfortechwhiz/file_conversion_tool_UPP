<?php

namespace App\Modules\Text\Json\Common\Tabular;

use App\Modules\Text\Json\Common\Reverse\TableParserInterface;

class TsvParser
    extends AbstractDelimitedParser
    implements TableParserInterface
{
    protected function delimiter(): string
    {
        return "\t";
    }
}