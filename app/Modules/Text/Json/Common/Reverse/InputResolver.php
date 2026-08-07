<?php

namespace App\Modules\Text\Json\Common\Reverse;

class InputResolver
{

    protected ZipExtractor $extractor;

    protected ManifestReader $reader;

    public function __construct()
    {

        $this->extractor =

            new ZipExtractor();

        $this->reader =

            new ManifestReader();

    }

    public function resolve(

        string $input,

        bool $isZip = false

    ): array
    {

        /*
        ---------------------
        Plain text
        ---------------------
        */

        if (

            !$isZip

        ) {

            return [

                "type" => "text",

                "content" => $input

            ];

        }

        /*
        ---------------------
        ZIP
        ---------------------
        */

        $workingDirectory =

            WRITEPATH

            . "reverse_"

            . uniqid()

            . DIRECTORY_SEPARATOR;

        $this->extractor->extract(

            $input,

            $workingDirectory

        );

        $manifest =

            $this->reader->read(

                $workingDirectory

            );

        return [

            "type" => "manifest",

            "manifest" => $manifest,

            "workingDirectory" => $workingDirectory

        ];

    }

}