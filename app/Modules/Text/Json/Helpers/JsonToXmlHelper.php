<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToXmlHelper
{
    public function convert(array $data,string $root="root"): string
    {
        $xml = new \SimpleXMLElement(
            "<?xml version=\"1.0\"?><{$root}></{$root}>"
        );

        $this->build($xml,$data);

        return $xml->asXML();
    }

    private function build(\SimpleXMLElement $xml,mixed $data): void
    {
        foreach($data as $key=>$value){

            $name = is_numeric($key)
                ? "item"
                : preg_replace('/[^a-zA-Z0-9_-]/','_',$key);

            if(is_array($value)){

                $child = $xml->addChild($name);

                $this->build($child,$value);

            }else{

                $xml->addChild(
                    $name,
                    htmlspecialchars((string)$value)
                );

            }

        }
    }
}