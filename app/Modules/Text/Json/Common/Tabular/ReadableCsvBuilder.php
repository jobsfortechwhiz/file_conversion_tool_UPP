<?php

namespace App\Modules\Text\Json\Common\Tabular;


class ReadableCsvBuilder
{

 public function build(
    array $json,
    string $outputFolder
): void
    {

        $extractor =

            new JsonEntityExtractor();

        $entities =

            $extractor->extract(

                $json

            );

        $writer =

            new CsvWriter();

        foreach(

            $entities as

            $name=>$rows

        ){

            if(empty($rows))
            {
                continue;
            }

          $writer->write(

    $outputFolder
    . DIRECTORY_SEPARATOR
    . $name
    . ".csv",

    $rows

);

        }

       
      

      

    }

}