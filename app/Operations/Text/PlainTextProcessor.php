<?php

declare(strict_types=1);

namespace App\Operations\Text;

use App\Engine\Core\AbstractProcessor;
use App\Engine\Requests\ProcessingRequest;
use App\Engine\Results\ProcessingResult;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform (UPP)
 * --------------------------------------------------------------------------
 * Plain Text Processor
 *
 * First sample processor.
 */

final class PlainTextProcessor extends AbstractProcessor
{
    /**
     * Processor Name
     */
    protected string $name = 'Plain Text Processor';

    /**
     * Version
     */
    protected string $version = '1.0.0';

    /**
     * Description
     */
    protected string $description =
        'Processes plain text input.';

    /**
     * Execute
     */
    public function process(
        ProcessingRequest $request
    ): ProcessingResult {

        $text = trim($request->text ?? '');

        $characters = mb_strlen($text);

        $words = str_word_count($text);

        $lines = $text === ''
            ? 0
            : substr_count($text, PHP_EOL) + 1;

        return (new ProcessingResult())

            ->message(
                'Plain text processed successfully.'
            )

            ->data([

                'original' => $text,

                'characters' => $characters,

                'words' => $words,

                'lines' => $lines,

            ]);
    }
}