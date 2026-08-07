<?php
namespace App\Modules\Text\Json\Common\Tabular;
use App\Modules\Text\Json\Common\Reverse\TableParserInterface;
class MarkdownParser
    extends AbstractStructuredParser implements TableParserInterface
{

    protected function extractRows(
        string $file
    ): array
    {

        return [];

    }

public function parseContent(string $content): array
{
    $tmp = tempnam(sys_get_temp_dir(), 'md_');

    file_put_contents($tmp, $content);

    $rows = $this->parse($tmp);

    unlink($tmp);

    return $rows;
}
}