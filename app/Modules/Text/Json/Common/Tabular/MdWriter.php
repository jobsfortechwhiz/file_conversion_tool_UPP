<?php

namespace App\Modules\Text\Json\Common\Tabular;

class MdWriter extends AbstractTableWriter
{
   public function write(
        string $path,
        string $title,
        array $rows
    ): void
    {
        if(empty($rows)){
            return;
        }

        $headers=array_keys($rows[0]);

        $out="# ".$title."\n\n";

        $out.="|".implode("|",$headers)."|\n";

        $out.="|";

        foreach($headers as $h){
            $out.="---|";
        }

        $out.="\n";

        foreach($rows as $row){

            $cells=[];

            foreach($headers as $h){

                $v=$row[$h]??"";

                if(is_array($v)){
                    $v=json_encode($v);
                }

                $cells[]=$v;
            }

            $out.="|".implode("|",$cells)."|\n";
        }

        file_put_contents($path,$out);
    }
    protected function beginDocument(

        $stream,

        string $title,

        array $headers

    ): void
    {

        fwrite(

            $stream,

            "# " . $title . PHP_EOL . PHP_EOL

        );

        fwrite(

            $stream,

            "| " .
            implode(" | ", $headers) .
            " |" .
            PHP_EOL

        );

        $separator = [];

        foreach ($headers as $header) {

            $separator[] = "---";

        }

        fwrite(

            $stream,

            "| " .
            implode(" | ", $separator) .
            " |" .
            PHP_EOL

        );

    }

    protected function writeRow(

        $stream,

        array $row

    ): void
    {

        $escaped = [];

        foreach ($row as $value) {

            $value = str_replace(

                "|",

                "\\|",

                (string)$value

            );

            $escaped[] = $value;

        }

        fwrite(

            $stream,

            "| " .
            implode(" | ", $escaped) .
            " |" .
            PHP_EOL

        );

    }

    protected function endDocument(

        $stream

    ): void
    {

        fwrite(

            $stream,

            PHP_EOL

        );

    }

}