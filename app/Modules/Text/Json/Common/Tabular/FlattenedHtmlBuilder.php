<?php

namespace App\Modules\Text\Json\Common\Tabular;

class FlattenedHtmlBuilder extends AbstractFlattenedBuilder
{

    protected function getExtension(): string
    {

        return "html";

    }

    protected function createWriter()
    {

        return new HtmlWriter();

    }

}