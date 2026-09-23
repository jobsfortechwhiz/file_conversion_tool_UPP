<?php

namespace App\Modules\Text\Json\Common\Tabular;

class JsonFlattener
{
    /**
     * Flatten JSON into multiple rows.
     *
     * Arrays of objects become multiple rows.
     *
     * Example:
     *
     * organizations:
     * [
     *     {"name": "A", "type": "X"},
     *     {"name": "B", "type": "Y"}
     * ]
     *
     * becomes:
     *
     * organizations.name | organizations.type
     * A                  | X
     * B                  | Y
     */
    public function flatten(array $json): array
    {
        return $this->flattenNode(
            $json,
            ""
        );
    }


    /**
     * Flatten one node.
     */
    private function flattenNode(
        mixed $value,
        string $path
    ): array {

        /*
        --------------------------------------------
        Primitive
        --------------------------------------------
        */

        if (!is_array($value)) {

            return [
                [
                    $path => $value
                ]
            ];
        }


        /*
        --------------------------------------------
        Empty array
        --------------------------------------------
        */

        if (empty($value)) {

            return [
                [
                    $path => ""
                ]
            ];
        }


        /*
        --------------------------------------------
        List
        --------------------------------------------
        */

        if ($this->isList($value)) {

            /*
            List of objects:
            
            [
                {"name": "A"},
                {"name": "B"}
            ]

            => multiple rows
            */

            if ($this->isListOfObjects($value)) {

                $rows = [];

                foreach ($value as $item) {

                    $itemRows =
                        $this->flattenNode(
                            $item,
                            $path
                        );

                    $rows = array_merge(
                        $rows,
                        $itemRows
                    );
                }

                return $rows;
            }


            /*
            ----------------------------------------
            List of primitive values
            ----------------------------------------

            Example:

            skills:
            [
                "Python",
                "JavaScript",
                "SQL"
            ]

            Keep them as one JSON value in the
            current row rather than creating:

            skills.0
            skills.1
            skills.2
            */

            return [
                [
                    $path =>
                        json_encode(
                            $value,
                            JSON_UNESCAPED_UNICODE |
                            JSON_UNESCAPED_SLASHES
                        )
                ]
            ];
        }


        /*
        --------------------------------------------
        Object
        --------------------------------------------
        */

        $rows = [
            []
        ];

        foreach ($value as $key => $child) {

            $newPath =
                $path === ""
                ? (string) $key
                : $path . "." . $key;

            $childRows =
                $this->flattenNode(
                    $child,
                    $newPath
                );

            /*
            Merge child rows with existing rows.
            */

            $rows =
                $this->combineRows(
                    $rows,
                    $childRows
                );
        }

        return $rows;
    }


    /**
     * Combine two row sets.
     *
     * If one side contains multiple rows,
     * the rows are combined so that values
     * from the object are repeated where
     * appropriate.
     */
    private function combineRows(
        array $leftRows,
        array $rightRows
    ): array {

        /*
        If either side has no rows.
        */

        if (empty($leftRows)) {
            return $rightRows;
        }

        if (empty($rightRows)) {
            return $leftRows;
        }


        /*
        If both sides contain one row,
        simply merge them.
        */

        if (
            count($leftRows) === 1 &&
            count($rightRows) === 1
        ) {

            return [
                array_merge(
                    $leftRows[0],
                    $rightRows[0]
                )
            ];
        }


        /*
        Multiple rows.
        
        Create combinations.
        */

        $result = [];

        foreach ($leftRows as $left) {

            foreach ($rightRows as $right) {

                $result[] =
                    array_merge(
                        $left,
                        $right
                    );
            }
        }

        return $result;
    }


    /**
     * Is sequential array?
     */
    private function isList(
        array $array
    ): bool {

        if (
            function_exists(
                "array_is_list"
            )
        ) {

            return array_is_list($array);
        }

        return
            array_keys($array) ===
            range(
                0,
                count($array) - 1
            );
    }


    /**
     * Is this a list of objects?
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

