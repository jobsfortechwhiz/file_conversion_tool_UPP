<?php

namespace App\Modules\Text\Json\Helpers;

class XmlToJsonHelper
{
    public function convert(string $xml): array
    {
        libxml_use_internal_errors(true);

        $xmlObj = simplexml_load_string(
            $xml,
            "SimpleXMLElement",
            LIBXML_NOCDATA
        );

        if($xmlObj===false){

            throw new \RuntimeException("Invalid XML.");

        }

        return json_decode(
            json_encode($xmlObj),
            true
        );
    }
}