<?php

namespace App\Modules\Text\Json\Common\Reverse;

interface TableParserInterface
{

    public function parse(

        string $file

    ): array;

}