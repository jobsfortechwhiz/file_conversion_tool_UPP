<?php

namespace App\Modules\Text\Json\Common\Tabular;

class HtmlWriter extends AbstractTableWriter
{

    protected function beginDocument(

        $stream,

        string $title,

        array $headers

    ): void
    {

        fwrite(

            $stream,

            "<!DOCTYPE html>\n"

        );

        fwrite(

            $stream,

            "<html>\n"

        );

        fwrite(

            $stream,

            "<head>\n"

        );

        fwrite(

            $stream,

            "<meta charset=\"UTF-8\">\n"

        );

        fwrite(

            $stream,

            "<title>".$title."</title>\n"

        );

        fwrite(

            $stream,

            "<style>

body{
font-family:Arial,sans-serif;
margin:20px;
}

table{
border-collapse:collapse;
width:100%;
}

th,td{
border:1px solid #999;
padding:8px;
text-align:left;
}

th{
background:#f2f2f2;
}

caption{
font-size:22px;
font-weight:bold;
margin-bottom:12px;
}

</style>\n"

        );

        fwrite(

            $stream,

            "</head>\n"

        );

        fwrite(

            $stream,

            "<body>\n"

        );

        fwrite(

            $stream,

            "<table>\n"

        );

        fwrite(

            $stream,

            "<caption>".htmlspecialchars($title)."</caption>\n"

        );

        fwrite(

            $stream,

            "<thead>\n<tr>"

        );

        foreach($headers as $header){

            fwrite(

                $stream,

                "<th>".htmlspecialchars($header)."</th>"

            );

        }

        fwrite(

            $stream,

            "</tr>\n</thead>\n"

        );

        fwrite(

            $stream,

            "<tbody>\n"

        );

    }

    protected function writeRow(

        $stream,

        array $row

    ): void
    {

        fwrite(

            $stream,

            "<tr>"

        );

        foreach($row as $value){

            fwrite(

                $stream,

                "<td>"

                .

                htmlspecialchars((string)$value)

                .

                "</td>"

            );

        }

        fwrite(

            $stream,

            "</tr>\n"

        );

    }

    protected function endDocument(

        $stream

    ): void
    {

        fwrite(

            $stream,

            "</tbody>\n"

        );

        fwrite(

            $stream,

            "</table>\n"

        );

        fwrite(

            $stream,

            "</body>\n"

        );

        fwrite(

            $stream,

            "</html>"

        );

    }

}