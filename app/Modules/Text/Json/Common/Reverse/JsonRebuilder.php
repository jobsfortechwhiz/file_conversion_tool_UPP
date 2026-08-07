<?php

namespace App\Modules\Text\Json\Common\Reverse;

class JsonRebuilder
{

    public function rebuild(

        array $manifest,

        EntityRepository $repository

    ): array
    {

        $mode =

            $manifest["mode"]

            ??

            "readable";

        switch (

            $mode

        ) {

            case "readable":

                return

                    $this->rebuildReadable(

                        $manifest,

                        $repository

                    );

            case "flattened":

                return

                    $this->rebuildFlattened(

                        $manifest,

                        $repository

                    );

            default:

                throw new \RuntimeException(

                    "Unknown manifest mode."

                );

        }

    }

    protected function rebuildReadable(

        array $manifest,

        EntityRepository $repository

    ): array
    {

        $json = [];

        foreach (

            $manifest["entities"]

            as

            $entity

        ) {

            $entityName =

                is_array($entity)

                ?

                ($entity["name"] ?? "")

                :

                $entity;

            if (

                $entityName === ""

            ) {

                continue;

            }

            $json[$entityName] =

                $repository->get(

                    $entityName

                );

        }

        return

            $json;

    }

    protected function rebuildFlattened(

        array $manifest,

        EntityRepository $repository

    ): array
    {

        return

            $repository->all();

    }

}