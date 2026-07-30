<?php

require '../vendor/autoload.php';

$class = \App\Modules\Text\Json\Operations\Format\DTO\JsonFormatRequest::class;

echo $class . "<br><br>";

var_dump(class_exists($class));