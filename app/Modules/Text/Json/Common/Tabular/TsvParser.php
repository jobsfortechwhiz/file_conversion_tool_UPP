<?php

namespace App\Modules\Text\Json\Common\Tabular;

class TsvParser
    extends AbstractDelimitedParser
{

    protected function delimiter(): string
    {

        return "\t";

    }

}