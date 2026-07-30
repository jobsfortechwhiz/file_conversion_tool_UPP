<?php

declare(strict_types=1);

namespace App\Engine\Requests;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform (UPP)
 * --------------------------------------------------------------------------
 * Immutable Processing Request
 *
 * Every request entering the engine is represented by this object.
 */

final readonly class ProcessingRequest
{
    /**
     * Processor Alias
     *
     * Example:
     *
     * text
     * json.format
     * pdf.merge
     * image.resize
     */
    public string $processor;

    /**
     * Uploaded Files
     */
    public array $files;

    /**
     * Raw Text
     */
    public ?string $text;

    /**
     * Processing Options
     */
    public array $options;

    /**
     * Constructor
     */
    public function __construct(
        string $processor,
        array $files = [],
        ?string $text = null,
        array $options = []
    ) {

        $this->processor = strtolower(trim($processor));

        $this->files = $files;

        $this->text = $text;

        $this->options = $options;

    }

    /**
     * Has uploaded files?
     */
    public function hasFiles(): bool
    {
        return !empty($this->files);
    }

    /**
     * Has text?
     */
    public function hasText(): bool
    {
        return $this->text !== null
            && trim($this->text) !== '';
    }

    /**
     * Get option.
     */
    public function option(
        string $key,
        mixed $default = null
    ): mixed {

        return $this->options[$key] ?? $default;

    }

    /**
     * Export request.
     */
    public function toArray(): array
    {
        return [

            'processor' => $this->processor,

            'files' => $this->files,

            'text' => $this->text,

            'options' => $this->options,

        ];
    }
}