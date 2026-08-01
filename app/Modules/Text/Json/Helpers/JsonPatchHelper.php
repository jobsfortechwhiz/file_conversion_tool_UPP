<?php

//namespace App\Modules\Text\Json\Operations\JsonPatch\Helpers;
namespace App\Modules\Text\Json\Helpers;

class JsonPatchHelper
{
    public function build(array $differences): array
    {
        $patch = [];

        foreach ($differences as $difference) {

            $path = '/' . str_replace('.', '/', $difference['path']);

            switch ($difference['type']) {

                case 'added':

                    $patch[] = [

                        'op'    => 'add',

                        'path'  => $path,

                        'value' => $difference['newValue']

                    ];

                    break;

                case 'removed':

                    $patch[] = [

                        'op'   => 'remove',

                        'path' => $path

                    ];

                    break;

                case 'modified':

                    $patch[] = [

                        'op'    => 'replace',

                        'path'  => $path,

                        'value' => $difference['newValue']

                    ];

                    break;

                case 'type_changed':

                    $patch[] = [

                        'op'    => 'replace',

                        'path'  => $path,

                        'value' => $difference['newValue']

                    ];

                    break;
            }
        }

        return $patch;
    }


}