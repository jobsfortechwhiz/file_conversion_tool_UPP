<?php

namespace App\Modules\Text\Json\Helpers;

class SummaryHelper
{
    public function buildSummary(
        string $operation,
        array $data
    ): array
    {
        switch ($operation) {

            case 'diff':
                return $this->buildDiffSummary($data);

            case 'patch':
                return $this->buildPatchSummary($data);

            case 'mergePatch':
                return $this->buildMergePatchSummary($data);

            case 'merge':
                return $this->buildMergeSummary($data);

            default:
                return [];
        }
    }

    private function buildDiffSummary(array $differences): array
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

    private function buildPatchSummary(array $patch): array
    {
        $summary = [];

        foreach ($patch as $p) {

            switch ($p['op']) {

                case 'add':

                    $summary[] =
                        "Add value at {$p['path']}";

                    break;

                case 'remove':

                    $summary[] =
                        "Remove {$p['path']}";

                    break;

                case 'replace':

                    $summary[] =
                        "Replace {$p['path']}";

                    break;
            }
        }

        return $summary;
    }

    private function buildMergePatchSummary(array $patch): array
    {
        $summary = [];

        foreach ($patch as $key => $value) {

            if ($value === null) {

                $summary[] =
                    "Delete '$key'";

            } else {

                $summary[] =
                    "Update '$key'";

            }

        }

        return $summary;
    }

    private function buildMergeSummary(array $merged): array
    {
        return [

            "Merged JSON created successfully.",

            "Total top-level keys : " . count($merged)

        ];
    }
}
