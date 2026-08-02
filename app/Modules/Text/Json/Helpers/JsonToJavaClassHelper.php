<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToJavaClassHelper
{
    private array $classes = [];

  
   public function convert(array $json): string
{
log_message('error','convert() entered');

    log_message('error', print_r($json,true));

    $this->classes=[];

   if (
    $this->isList($json)
    && !empty($json)
    && is_array($json[0])
) {
    $json = $json[0];
}

     
    log_message('error','After list check');
    log_message('error',print_r($json,true));

    $this->generateClass(

        "Root",

        $json

    );

    return $this->buildOutput();
}

private function generateClass(

    string $className,

    array $data

): void {

    if(isset($this->classes[$className])){

        return;

    }

    $this->classes[$className] = [

        "fields"=>[],

        "values"=>[]

    ];

    foreach($data as $key=>$value){

        /*
        -----------------------
        Primitive
        -----------------------
        */

        if ($key === '' || $key === null) {
    continue;
}

        if(!is_array($value)){

            $this->classes[$className]["fields"][$key] =

                $this->detectType($value);

            $this->classes[$className]["values"][$key] =

                $value;

            continue;

        }

        /*
        -----------------------
        Nested Object
        -----------------------
        */

        if(!$this->isList($value)){

            $child = ucfirst($key);

            $this->generateClass(

                $child,

                $value

            );

            $this->classes[$className]["fields"][$key] =

                $child;

            $this->classes[$className]["values"][$key] =

                $value;

            continue;

        }

        /*
        -----------------------
        List
        -----------------------
        */

        $type =

            $this->detectListType(

                ucfirst(rtrim($key,"s")),

                $value

            );

        $this->classes[$className]["fields"][$key] =

            $type;

        $this->classes[$className]["values"][$key] =

            $value;

    }

}

private function detectType(
    mixed $value
): string
{
    if(is_string($value))
        return "String";

    if(is_bool($value))
        return "Boolean";

    if(is_int($value))
        return "Integer";

    if(is_float($value))
        return "Double";

    if(is_null($value))
        return "Object";

    return "Object";
}

private function detectListType(
    string $classHint,
    array $list
): string
{
    if (empty($list)) {
        return "List<Object>";
    }

    $first = $list[0];

    if (is_string($first)) {
        return "List<String>";
    }

    if (is_int($first)) {
        return "List<Integer>";
    }

    if (is_float($first)) {
        return "List<Double>";
    }

    if (is_bool($first)) {
        return "List<Boolean>";
    }

    if (is_array($first)) {

        $this->generateClass(
            $classHint,
            $first
        );

        return "List<{$classHint}>";
    }

    return "List<Object>";
}

    private function isList(array $array): bool
    {
        return array_keys($array) === range(0,count($array)-1);
    }

private function buildOutput(): string
{
    $java = "import java.util.*;\n\n";

    foreach ($this->classes as $className => $class) {

        $java .= "public class {$className} {\n\n";

        foreach ($class["fields"] as $field => $type) {

            $java .= "    public {$type} {$field};\n";

        }

        $java .= "\n}\n\n";
    }

    return trim($java);
}




private function buildNestedInitialization(
    string $parent,
    string $field,
    mixed $value,
    int $indent
): string
{
    return "";
}

private function buildListInitialization(
    string $field,
    array $list,
    int $indent
): string
{
    return "";
}

private function buildInitialization(
    string $field,
    mixed $value,
    int $indent
): string
{
    return "";
}


}