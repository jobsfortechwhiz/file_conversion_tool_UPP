<?php

namespace App\Modules\Text\Json\Common\Reverse;

class ManifestReader
{

    public function read(

        string $workingDirectory

    ): array
    {

        $manifestFile =

            $workingDirectory

            . DIRECTORY_SEPARATOR

            . "manifest.json";

        if (

            !is_file(

                $manifestFile

            )

        ) {

            throw new \RuntimeException(

                "manifest.json not found."

            );

        }

        $manifest =

            json_decode(

                file_get_contents(

                    $manifestFile

                ),

                true

            );

        if (

            !is_array(

                $manifest

            )

        ) {

            throw new \RuntimeException(

                "Invalid manifest.json"

            );

        }

        return

            $manifest;

    }

}