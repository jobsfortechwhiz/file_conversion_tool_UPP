<?php
namespace App\Modules\Text\Json\Helpers;
class Base64ToJsonHelper
{
    public function convert(string $content): array
    {
        return unserialize(
            base64_decode($content)
        );
    }
}