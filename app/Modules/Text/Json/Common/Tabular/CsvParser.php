<?php

namespace App\Modules\Text\Json\Common\Tabular;

class CsvParser
    extends AbstractDelimitedParser
{

    protected function delimiter(): string
    {

        return ",";

    }

}