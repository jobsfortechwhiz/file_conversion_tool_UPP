<?php

namespace App\Modules\Text\Json\Common\Parser;

interface ParserInterface
{
    public function parse(
        string $filePath
    ): array;
}