<?php

namespace App\Modules\Text\Json\Common\Reverse;

class EntityRepository
{

    protected array $entities = [];

    public function add(

        string $entity,

        array $rows

    ): void
    {

        $this->entities[

            $entity

        ] = $rows;

    }

    public function get(

        string $entity

    ): array
    {

        return

            $this->entities[

                $entity

            ] ??

            [];

    }

    public function has(

        string $entity

    ): bool
    {

        return

            isset(

                $this->entities[

                    $entity

                ]

            );

    }

    public function all(): array
    {

        return

            $this->entities;

    }

}