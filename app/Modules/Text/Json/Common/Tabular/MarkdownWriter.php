<?php

namespace App\Modules\Text\Json\Common\Tabular;

class MarkdownWriter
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
}