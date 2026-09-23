<?php

namespace App\Modules\Text\Json\Common\Tabular;

class JsonEntityExtractor
{
    private array $entities = [];

    /**
     * Convert JSON into readable entities.
     *
     * Rules:
     *
     * Object:
     *   one row
     *
     * Array of objects:
     *   multiple rows of the same entity
     *
     * Array of scalar values:
     *   remains inside the parent row
     *
     * Nested object:
     *   becomes its own entity
     */
    public function extract(array $json): array
    {
        $this->entities = [];

        foreach ($json as $key => $value) {

            $entityName = $this->entityName(
                (string) $key
            );

            /*
             * Root array of objects
             *
             * organizations => Organizations
             * employees     => Employees
             */
            if (
                is_array($value) &&
                $this->isList($value) &&
                $this->isListOfObjects($value)
            ) {

                foreach ($value as $item) {

                    $this->processObject(
                        $entityName,
                        $item
                    );
                }

                continue;
            }

            /*
             * Root object
             *
             * location  => Location
             * projects  => Projects
             * metadata  => Metadata
             */
            if (
                is_array($value) &&
                !$this->isList($value)
            ) {

                $this->processObject(
                    $entityName,
                    $value
                );

                continue;
            }

            /*
             * Root scalar / scalar array
             */
            $this->addRow(
                $entityName,
                [
                    "value" => $value
                ]
            );
        }

        return $this->entities;
    }


    /**
     * Process one object.
     */
    private function processObject(
        string $entityName,
        array $object
    ): void {

        $row = [];

        foreach ($object as $key => $value) {

            /*
             * ------------------------------------
             * Scalar
             * ------------------------------------
             */

            if (!is_array($value)) {

                $row[$key] = $value;

                continue;
            }


            /*
             * ------------------------------------
             * Empty array
             * ------------------------------------
             */

            if (empty($value)) {

                $row[$key] = [];

                continue;
            }


            /*
             * ------------------------------------
             * List
             * ------------------------------------
             */

            if ($this->isList($value)) {

                /*
                 * Array of objects
                 *
                 * Example:
                 *
                 * employees: [
                 *   {...},
                 *   {...}
                 * ]
                 *
                 * This is a separate entity.
                 */

                if (
                    $this->isListOfObjects($value)
                ) {

                    /*
                     * Finish current row first.
                     */
                    if (!empty($row)) {

                        $this->addRow(
                            $entityName,
                            $row
                        );

                        $row = [];
                    }


                    /*
                     * Create one row for every object.
                     */

                    $childEntityName =
                        $this->entityName(
                            (string) $key
                        );

                    foreach ($value as $item) {

                        $this->processObject(
                            $childEntityName,
                            $item
                        );
                    }

                    continue;
                }


                /*
                 * Array of scalar values.
                 *
                 * Example:
                 *
                 * departments:
                 * [
                 *   "Computer Science",
                 *   "Mathematics"
                 * ]
                 *
                 * Keep it in the current row.
                 */

                $row[$key] = $value;

                continue;
            }


            /*
             * ------------------------------------
             * Nested object
             * ------------------------------------
             *
             * Example:
             *
             * address: {
             *   street: "...",
             *   city: "...",
             *   zip: "..."
             * }
             *
             * Creates Address entity.
             */

            $childEntityName =
                $this->entityName(
                    (string) $key
                );

            $this->processObject(
                $childEntityName,
                $value
            );
        }


        /*
         * Add current entity row.
         */

        if (!empty($row)) {

            $this->addRow(
                $entityName,
                $row
            );
        }
    }


    /**
     * Add one row to an entity.
     */
    private function addRow(
        string $entityName,
        array $row
    ): void {

        if (
            !isset(
                $this->entities[$entityName]
            )
        ) {

            $this->entities[$entityName] = [];
        }

        $this->entities[$entityName][] =
            $row;
    }


    /**
     * Convert key to entity name.
     */
    private function entityName(
        string $name
    ): string {

        $name = trim($name);

        if ($name === '') {
            return 'Data';
        }

        return ucfirst($name);
    }


    /**
     * Determine whether array is a list.
     */
    private function isList(
        array $array
    ): bool {

        if (
            function_exists('array_is_list')
        ) {

            return array_is_list($array);
        }

        return array_keys($array) ===
            range(
                0,
                count($array) - 1
            );
    }


    /**
     * Determine whether list contains objects.
     */
    private function isListOfObjects(
        array $array
    ): bool {

        if (!$this->isList($array)) {
            return false;
        }

        if (empty($array)) {
            return false;
        }

        foreach ($array as $item) {

            if (
                !is_array($item) ||
                $this->isList($item)
            ) {

                return false;
            }
        }

        return true;
    }
}

