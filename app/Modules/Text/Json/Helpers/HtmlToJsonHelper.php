<?php

namespace App\Modules\Text\Json\Helpers;

use App\Modules\Text\Json\Common\Reverse\InputResolver;
use App\Modules\Text\Json\Common\Tabular\HtmlParser;

class HtmlToJsonHelper
{

    protected InputResolver $resolver;

    protected HtmlParser $parser;

    public function __construct()
    {

        $this->resolver =

            new InputResolver();

        $this->parser =

            new HtmlParser();

    }

    public function convert(
        string $input
    ): array
    {

        $resolved =

            $this->resolver->resolve(

                $input

            );

        if (

            $resolved["type"]

            ===

            "text"

        ) {

            return

                $this->parser->parseContent(

                    $resolved["content"]

                );

        }

        return [];

    }

}