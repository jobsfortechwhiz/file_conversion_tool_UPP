<?php
namespace App\Modules\Text\Json\Helpers;
class SummaryHelper
{
        public function buildSummary(array $differences): array
{
    $summary = [];

    foreach ($differences as $d) {

        switch ($d['type']) {

            case 'added':

                $summary[] =
                    "Added '{$d['path']}' = "
                    . json_encode($d['newValue']);

                break;

            case 'removed':

                $summary[] =
                    "Removed '{$d['path']}'";

                break;

            case 'modified':

                $summary[] =
                    "Changed '{$d['path']}' from "
                    . json_encode($d['oldValue'])
                    . " to "
                    . json_encode($d['newValue']);

                break;

            case 'type_changed':

                $summary[] =
                    "Changed datatype of '{$d['path']}'";

                break;
        }
    }

    return $summary;
}
}