<?php

namespace App\Modules\Text\Json\Common\Tabular;

class JsonEntityExtractor
{

    /**
     * [
     *   "Company"=>[],
     *   "Departments"=>[],
     *   ...
     * ]
     */
    private array $entities = [];

    public function extract(

        array $json

    ): array {

        $this->entities = [];

        foreach (

            $json as $name=>$value

        ) {

            $this->visit(

                ucfirst($name),

                $value

            );

        }

        return $this->entities;

    }

    /**
     * Recursive traversal
     */
    private function visit(

        string $entityName,

        mixed $data

    ): void {

        if (

            !is_array($data)

        ) {

            return;

        }

        /*
        -------------------------
        Object
        -------------------------
        */

        if (

            !$this->isList($data)

        ) {

            $row = [];

            foreach (

                $data as $key=>$value

            ) {

                if (

                    is_array($value)

                ) {

                    /*
                    nested arrays become
                    new entities
                    */

                    $this->visit(

                        ucfirst($key),

                        $value

                    );

                }

                else {

                    $row[$key] =

                        $value;

                }

            }

            if (

                !empty($row)

            ) {

                $this->entities[$entityName][] =

                    $row;

            }

            return;

        }

        /*
        -------------------------
        Array
        -------------------------
        */

        foreach (

            $data as $item

        ) {

            if (

                is_array($item)

            ) {

                $this->visit(

                    $entityName,

                    $item

                );

            }

        }

    }

    private function isList(

        array $array

    ): bool {

        if (

            function_exists(

                "array_is_list"

            )

        ) {

            return array_is_list(

                $array

            );

        }

        return

            array_keys($array)

            ===

            range(

                0,

                count($array)-1

            );

    }

}