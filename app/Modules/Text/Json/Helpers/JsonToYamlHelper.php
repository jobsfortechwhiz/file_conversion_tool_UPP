<?php

namespace App\Modules\Text\Json\Helpers;

use Symfony\Component\Yaml\Yaml;

class JsonToYamlHelper
{
    public function convert(array $data): string
    {
        return Yaml::dump(
            $data,
            10,
            2,
            Yaml::DUMP_MULTI_LINE_LITERAL_BLOCK
        );
    }
}