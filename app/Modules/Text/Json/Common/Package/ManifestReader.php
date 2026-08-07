<?php

namespace App\Modules\Text\Json\Common\Package;

use ZipArchive;

class ManifestReader
{

    public function hasManifest(
        string $zipPath
    ): bool
    {

        $zip = new ZipArchive();

        if (

            $zip->open($zipPath)

            !==

            true

        ) {

            return false;

        }

        $index =

            $zip->locateName(

                "manifest.json",

                ZipArchive::FL_NOCASE

            );

        $zip->close();

        return

            $index !== false;

    }

    public function read(
        string $zipPath
    ): ?array
    {

        $zip = new ZipArchive();

        if (

            $zip->open($zipPath)

            !==

            true

        ) {

            return null;

        }

        $content =

            $zip->getFromName(

                "manifest.json"

            );

        $zip->close();

        if (

            $content === false

        ) {

            return null;

        }

        $manifest =

            json_decode(

                $content,

                true

            );

        if (

            !is_array($manifest)

        ) {

            return null;

        }

        return $manifest;

    }

}