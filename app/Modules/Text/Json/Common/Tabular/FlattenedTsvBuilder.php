<?php

namespace App\Modules\Text\Json\Common\Tabular;

class FlattenedTsvBuilder extends AbstractFlattenedBuilder
{

    protected function getExtension(): string
    {

        return "tsv";

    }

    protected function createWriter()
    {

        return new TsvWriter();

    }

}