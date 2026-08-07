<?php

namespace App\Modules\Text\Json\Common\Tabular;

class ReadableHtmlBuilder extends AbstractReadableBuilder
{

    protected function getExtension(): string
    {

        return "html";

    }

    protected function createWriter()
    {

        return new HtmlWriter();

    }

    public function getEntityNames(): array
{
    return $this->entityNames;
}
}