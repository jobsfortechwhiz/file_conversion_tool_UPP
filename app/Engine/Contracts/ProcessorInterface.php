<?php

declare(strict_types=1);

namespace App\Engine\Contracts;

use App\Engine\Requests\ProcessingRequest;
use App\Engine\Results\ProcessingResult;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform (UPP)
 * --------------------------------------------------------------------------
 * Every processor in the engine MUST implement this interface.
 *
 * Examples:
 *  - PlainTextProcessor
 *  - JsonFormatterProcessor
 *  - XmlBeautifierProcessor
 *  - PdfMergeProcessor
 *  - WordToPdfProcessor
 *  - OCRProcessor
 */

interface ProcessorInterface
{
    /**
     * Validate incoming request.
     */
    public function validate(
        ProcessingRequest $request
    ): bool;

    /**
     * Execute processing.
     */
    public function process(
        ProcessingRequest $request
    ): ProcessingResult;

    /**
     * Processor information.
     */
    public function info(): array;
}