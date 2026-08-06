<?php

namespace App\Modules\Text\Json\Common\Tabular;

class FlattenedMarkdownBuilder extends AbstractFlattenedBuilder
{

    protected function getExtension(): string
    {

        return "md";

    }

    protected function createWriter()
    {

        return new MdWriter();

    }

}