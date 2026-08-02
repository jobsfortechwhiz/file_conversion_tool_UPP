<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToXmlHelper
{
    public function convert(array $data, string $root = "root"): string
    {
        $xml = new \SimpleXMLElement(
            "<?xml version=\"1.0\" encoding=\"UTF-8\"?><{$root}></{$root}>"
        );

        $this->build($xml, $data);

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;

        return $dom->saveXML();
    }

    private function build(\SimpleXMLElement $xml, mixed $data, string $defaultNode = "item"): void
    {
        if (!is_array($data)) {

            $xml[0] = $this->scalar($data);

            return;
        }

        foreach ($data as $key => $value) {

            $node = is_numeric($key)
                ? $defaultNode
                : $this->safeTag($key);

            if (is_array($value)) {

                if ($this->isSequential($value)) {

                    /*
                     JSON array
                    */

                    foreach ($value as $item) {

                        $child = $xml->addChild($node);

                        $this->build($child, $item);

                    }

                } else {

                    /*
                     JSON object
                    */

                    $child = $xml->addChild($node);

                    $this->build($child, $value);

                }

            } else {

                $xml->addChild(
                    $node,
                    htmlspecialchars(
                        $this->scalar($value),
                        ENT_XML1 | ENT_COMPAT,
                        'UTF-8'
                    )
                );

            }

        }
    }

    private function scalar(mixed $value): string
    {
        if ($value === null) {

            return "";

        }

        if (is_bool($value)) {

            return $value ? "true" : "false";

        }

        return (string)$value;
    }

    private function safeTag(string $name): string
    {
        $name = preg_replace('/[^A-Za-z0-9_-]/', '_', $name);

        if (preg_match('/^[0-9]/', $name)) {

            $name = "_" . $name;

        }

        return $name;
    }

    private function isSequential(array $array): bool
    {
        return array_keys($array) === range(0, count($array) - 1);
    }
}