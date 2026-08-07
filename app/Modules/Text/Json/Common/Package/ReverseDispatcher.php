<?php

namespace App\Modules\Text\Json\Common\Package;

use RuntimeException;

class ReverseDispatcher
{

    public function parserClass(
        string $targetFormat
    ): string
    {

        $targetFormat =

            strtolower($targetFormat);

        return match($targetFormat){

            "csv"

                =>

                \App\Modules\Text\Json\Common\Tabular\CsvParser::class,

            "tsv"

                =>

                \App\Modules\Text\Json\Common\Tabular\TsvParser::class,

            "markdown",

            "md"

                =>

                \App\Modules\Text\Json\Common\Tabular\MarkdownParser::class,

            "html"

                =>

                \App\Modules\Text\Json\Common\Tabular\HtmlParser::class,

            default

                =>

                throw new RuntimeException(

                    "Unsupported reverse format : "

                    .$targetFormat

                )

        };

    }

}