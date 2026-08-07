<?php

namespace App\Modules\Text\Json\Common\Package;

class ManifestBuilder
{
    public function build(
        string $sourceFormat,
        string $targetFormat,
        array $entities,
        bool $hasReadable,
        bool $hasFlattened
    ): array
    {

        return [

            "packageVersion" => "1.0",

            "converterVersion" => "1.0",

            "generatedAt" => date("c"),

            "sourceFormat" => $sourceFormat,

            "targetFormat" => $targetFormat,

            "contains" => [

                "readable" => $hasReadable,

                "flattened" => $hasFlattened

            ],

            "entities" => $entities

        ];

    }
}