<?php
class JsonSizeHelper
{
    public static function bytes(string $text): int
    {
        return strlen($text);
    }

    public static function kb(string $text): float
    {
        return round(strlen($text)/1024,2);
    }

    public static function mb(string $text): float
    {
        return round(strlen($text)/1024/1024,2);
    }

    public static function savings(string $original,string $new): float
    {
        return round(
            (strlen($original)-strlen($new))
            /strlen($original)
            *100,
            2
        );
    }
}