<?php

namespace App\Modules\Text\Json\Common\Tabular;

class ReadableCsvBuilder extends AbstractReadableBuilder
{

    protected function getExtension(): string
    {

        return "csv";

    }

    protected function createWriter()
    {

        return new CsvWriter();

    }
public function getEntityNames(): array
{
    return $this->entityNames;
}
}