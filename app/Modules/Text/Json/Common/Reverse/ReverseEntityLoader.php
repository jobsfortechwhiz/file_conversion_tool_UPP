<?php

namespace App\Modules\Text\Json\Common\Reverse;

use App\Modules\Text\Json\Common\Reverse\EntityRepository;
use App\Modules\Text\Json\Common\Reverse\TableParserInterface;

class ReverseEntityLoader
{

    public function load(

        EntityRepository $repository,

        TableParserInterface $parser,

        string $extension,

        array $manifest,

        string $workingDirectory

    ): void
    {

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

            $path =

                $workingDirectory

                . DIRECTORY_SEPARATOR

                . $entityName

                . "."

                . $extension;

            if (

                !is_file(

                    $path

                )

            ) {

                continue;

            }

            $rows =

                $parser->parse(

                    $path

                );

            $repository->add(

                $entityName,

                $rows

            );

        }

    }

}