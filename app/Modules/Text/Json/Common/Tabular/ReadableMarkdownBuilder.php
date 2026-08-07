<?php

namespace App\Modules\Text\Json\Common\Tabular;

class ReadableMarkdownBuilder extends AbstractReadableBuilder
{

    protected function getExtension(): string
    {

        return "md";

    }

    protected function createWriter()
    {

        return new MdWriter();

    }

    public function getEntityNames(): array
{
    return $this->entityNames;
}

}