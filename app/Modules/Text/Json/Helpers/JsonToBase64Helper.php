<?php
namespace App\Modules\Text\Json\Helpers;
class JsonToBase64Helper
{
    public function convert(array $json): string
    {
        return base64_encode(
            serialize($json)
        );
    }
}