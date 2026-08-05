<?php

namespace App\Modules\Text\Json\Common\Tabular;

class HeaderFormatter
{

    public const MODE_FLATTENED = "flattened";

    public const MODE_READABLE = "readable";

    private string $mode;

    public function __construct(

        string $mode = self::MODE_FLATTENED

    ) {

        $this->mode = $mode;

    }

    public function format(string $path): string
    {

        if (

            $this->mode === self::MODE_FLATTENED

        ) {

            return $path;

        }

        return $this->toReadable(

            $path

        );

    }

    /**
     * company.departments.0.employees.0.contact.email
     *
     * ↓
     *
     * Company Departments Employees Contact Email
     */

    private function toReadable(string $path): string
    {

        $parts = explode(

            ".",

            $path

        );

        $parts = array_filter(

            $parts,

            static fn($part) =>

                !is_numeric($part)

        );

        $parts = array_map(

            function ($part) {

                $part = str_replace(

                    "_",

                    " ",

                    $part

                );

                return ucwords($part);

            },

            $parts

        );

        return implode(

            " ",

            $parts

        );

    }

}