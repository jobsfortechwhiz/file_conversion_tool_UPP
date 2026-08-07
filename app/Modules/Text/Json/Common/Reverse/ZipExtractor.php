<?php

namespace App\Modules\Text\Json\Common\Reverse;

use ZipArchive;

class ZipExtractor
{

    public function extract(

        string $zipFile,

        string $destination

    ): string
    {

        if (

            !is_file(

                $zipFile

            )

        ) {

            throw new \RuntimeException(

                "ZIP file not found."

            );

        }

        if (

            !is_dir(

                $destination

            )

        ) {

            mkdir(

                $destination,

                0777,

                true

            );

        }

        $zip =

            new ZipArchive();

        if (

            $zip->open(

                $zipFile

            )

            !==

            true

        ) {

            throw new \RuntimeException(

                "Unable to open ZIP."

            );

        }

        $zip->extractTo(

            $destination

        );

        $zip->close();

        return

            $destination;

    }

}