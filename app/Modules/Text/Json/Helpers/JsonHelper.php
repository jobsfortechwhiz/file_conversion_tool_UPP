<?php
class JsonHelper
{
    public static function decode(string $json): mixed
    {
        return json_decode($json, true);
    }

    public static function encodePretty(array $data): string
    {
        return json_encode(
            $data,
            JSON_PRETTY_PRINT
            | JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
        );
    }

    public static function encodeCompact(array $data): string
    {
        return json_encode($data);
    }
}

