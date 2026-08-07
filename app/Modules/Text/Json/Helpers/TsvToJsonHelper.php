<?php

namespace App\Modules\Text\Json\Helpers;

use App\Modules\Text\Json\Common\Reverse\InputResolver;
use App\Modules\Text\Json\Common\Tabular\TsvParser;

class TsvToJsonHelper
{

    protected InputResolver $resolver;

    protected TsvParser $parser;

    public function __construct()
    {

        $this->resolver =

            new InputResolver();

        $this->parser =

            new TsvParser();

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