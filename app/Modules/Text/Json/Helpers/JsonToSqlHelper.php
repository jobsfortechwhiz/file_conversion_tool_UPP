<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToSqlHelper
{
    public function convert(
        array $data,
        string $table = "my_table"
    ): string
    {
        if (!array_is_list($data)) {

            $data = [$data];

        }

        $sql = [];

        foreach ($data as $row) {

            $columns = [];
            $values  = [];

            foreach ($row as $key => $value) {

                $columns[] = "`{$key}`";

                if (is_null($value)) {

                    $values[] = "NULL";

                }

                elseif (is_bool($value)) {

                    $values[] = $value ? "1" : "0";

                }

                elseif (is_numeric($value)) {

                    $values[] = $value;

                }

                elseif (is_array($value)) {

                    $values[] =
                        "'" .
                        addslashes(
                            json_encode($value)
                        ) .
                        "'";

                }

                else {

                    $values[] =
                        "'" .
                        addslashes($value) .
                        "'";

                }

            }

            $sql[] =
                "INSERT INTO `{$table}` (" .
                implode(",", $columns) .
                ") VALUES (" .
                implode(",", $values) .
                ");";

        }

        return implode("\n\n", $sql);
    }
}