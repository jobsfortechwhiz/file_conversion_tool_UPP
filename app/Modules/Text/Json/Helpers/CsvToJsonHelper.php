<?php

namespace App\Modules\Text\Json\Helpers;

use App\Modules\Text\Json\Common\Reverse\InputResolver;
use App\Modules\Text\Json\Common\Tabular\CsvParser;

class CsvToJsonHelper
{

    protected InputResolver $resolver;

    protected CsvParser $parser;

    public function __construct()
    {

        $this->resolver =

            new InputResolver();

        $this->parser =

            new CsvParser();

    }

  public function convert(

    string $input,

    bool $isZip = false

): array
{

    $resolved =

        $this->resolver->resolve(

            $input,

            $isZip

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

    /*
    ZIP
    */

   $manifest =

    $resolved["manifest"];

$workingDirectory =

    $resolved["workingDirectory"];

$repository =

    new EntityRepository();

$loader =

    new ReverseEntityLoader();

$loader->load(

    $repository,

    $this->parser,

    $manifest,

    $workingDirectory

);

$rebuilder =

    new JsonRebuilder();

return

    $rebuilder->rebuild(

        $manifest,

        $repository

    );

}

}