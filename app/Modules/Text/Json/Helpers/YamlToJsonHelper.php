<?php

namespace App\Modules\Text\Json\Helpers;

use Symfony\Component\Yaml\Yaml;

class YamlToJsonHelper
{
    public function convert(string $yaml): array
    {
        return Yaml::parse($yaml);
    }
}