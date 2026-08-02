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

): string {

    if(empty($list)){

        return "List<Object>";

    }

    $first = $list[0];

    if(is_string($first))

        return "List<String>";

    if(is_int($first))

        return "List<Integer>";

    if(is_float($first))

        return "List<Double>";

    if(is_bool($first))

        return "List<Boolean>";

    if(is_array($first)){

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
    $java = "";

    $java .= "import java.util.*;\n\n";

    foreach ($this->classes as $className => $class) {

        $java .= "public class {$className} {\n\n";

        /*
        --------------------------
        Fields
        --------------------------
        */

        // foreach ($class["fields"] as $name => $type) {

        //     $java .=

        //         "    private {$type} {$name};\n";

        // }

        // $java .= "\n";

        foreach ($class["fields"] as $name => $type) {

    $method = ucfirst($name);

    $java .=
"    public {$type} get{$method}() {
        return {$name};
    }

";

    $java .=
"    public void set{$method}({$type} {$name}) {
        this.{$name} = {$name};
    }

";

}

        /*
        --------------------------
        Default Constructor
        --------------------------
        */

        $java .=

            "    public {$className}(){\n\n";

        foreach (

            $class["values"]

            as

            $field

            =>

            $value

        ) {

            $java .=

                $this->buildInitialization(

                    $field,

                    $value,

                    2

                );

        }

        $java .=

            "    }\n\n";

        $java .=

            "}\n\n";

    }

    return trim($java);
}

private function buildInitialization(

    string $field,

    mixed $value,

    int $indent

): string {

    $tab = str_repeat(

        "    ",

        $indent

    );

    if (

        is_string($value)

    ) {

        return

            "{$tab}{this.field} = \""

            .

            addslashes($value)

            .

            "\";\n\n";

    }

    if (

        is_bool($value)

    ) {

        return

            "{$tab}{this.field} = "

            .

            (

                $value

                ?

                "true"

                :

                "false"

            )

            .

            ";\n\n";

    }

    if (

        is_int($value)

        ||

        is_float($value)

    ) {

        return

            "{$tab}{this.field} = {$value};\n\n";

    }

    if (

        is_null($value)

    ) {

        return

            "{$tab}{this.field} = null;\n\n";

    }

    if (

        is_array($value)

    ) {

        if (

            $this->isList($value)

        ) {

            return

                $this->buildListInitialization(

                    $field,

                    $value,

                    $indent

                );

        }

        $className = ucfirst($field);

        $code =

            "{$tab}{this.field} = new {$className}();\n\n";

        foreach (

            $value

            as

            $k

            =>

            $v

        ) {

            $code .=

                $this->buildNestedInitialization(

                    $field,

                    $k,

                    $v,

                    $indent

                );

        }

        return $code;

    }

    return "";
}

private function buildNestedInitialization(
    string $parent,
    string $field,
    mixed $value,
    int $indent
): string
{
    $tab = str_repeat("    ", $indent);

    if (is_array($value)) {

        if ($this->isList($value)) {

            return $this->buildListInitialization(
                "{$parent}.{$field}",
                $value,
                $indent
            );

        }

        $className = ucfirst($field);

        $code = "{$tab}{$parent}.{$field} = new {$className}();\n";

        foreach ($value as $k => $v) {

            $code .= $this->buildNestedInitialization(
                "{$parent}.{$field}",
                $k,
                $v,
                $indent
            );

        }

        return $code;
    }

    if (is_string($value))
        return "{$tab}{$parent}.{$field} = \"" . addslashes($value) . "\";\n";

    if (is_bool($value))
        return "{$tab}{$parent}.{$field} = " . ($value ? "true" : "false") . ";\n";

    if (is_int($value) || is_float($value))
        return "{$tab}{$parent}.{$field} = {$value};\n";

    if ($value === null)
        return "{$tab}{$parent}.{$field} = null;\n";

    return "";
}

private function buildListInitialization(
    string $field,
    array $list,
    int $indent
): string
{
    $tab = str_repeat("    ", $indent);

    if (empty($list)) {

        return "{$tab}{$field} = new ArrayList<>();\n";

    }

    /*
    -----------------------
    Primitive List
    -----------------------
    */

    if (!is_array($list[0])) {

        $code = "{$tab}{$field} = Arrays.asList(";

        $items = [];

        foreach ($list as $v) {

            if (is_string($v))
                $items[] = '"' . addslashes($v) . '"';
            elseif (is_bool($v))
                $items[] = $v ? "true" : "false";
            elseif ($v === null)
                $items[] = "null";
            else
                $items[] = $v;

        }

        $code .= implode(", ", $items);

        $code .= ");\n";

        return $code;
    }

    /*
    -----------------------
    Object List
    -----------------------
    */

    $className = ucfirst(rtrim(basename(str_replace(".", "/", $field)), "s"));

    $code = "{$tab}{$field} = new ArrayList<>();\n\n";

    $index = 1;

    foreach ($list as $object) {

        $var = strtolower($className) . $index;

        $code .= "{$tab}{$className} {$var} = new {$className}();\n";

        foreach ($object as $k => $v) {

            $code .= $this->buildNestedInitialization(
                $var,
                $k,
                $v,
                $indent
            );

        }

        $code .= "{$tab}{$field}.add({$var});\n\n";

        $index++;

    }

    return $code;
}

}