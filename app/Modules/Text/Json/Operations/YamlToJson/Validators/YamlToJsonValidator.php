<?php

namespace App\Modules\Text\Json\Operations\YamlToJson\Validators;

use Symfony\Component\Yaml\Yaml;
use Symfony\Component\Yaml\Exception\ParseException;

class YamlToJsonValidator
{
    public function validate(string $content): array
    {
        $errors=[];

        if(trim($content)===""){

            $errors[]="YAML content cannot be empty.";

            return $errors;

        }

        try{

            Yaml::parse($content);

        }catch(ParseException $e){

            $errors[]=$e->getMessage();

        }

        return $errors;
    }
}