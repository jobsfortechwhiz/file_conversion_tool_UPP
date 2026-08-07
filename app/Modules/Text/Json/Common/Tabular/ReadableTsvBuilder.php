<?php

namespace App\Modules\Text\Json\Common\Tabular;

class ReadableTsvBuilder extends AbstractReadableBuilder
{

    protected function getExtension(): string
    {

        return "tsv";

    }

    protected function createWriter()
    {

        return new TsvWriter();

    }

    private array $entityNames = [];

public function getEntityNames(): array
{
    return $this->entityNames;
}

}