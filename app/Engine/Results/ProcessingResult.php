<?php

declare(strict_types=1);

namespace App\Engine\Results;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform
 * --------------------------------------------------------------------------
 *
 * Standard processing result.
 *
 * Every processor MUST return ProcessingResult.
 */

final class ProcessingResult
{
    /**
     * Success Flag
     */
    private bool $success = true;

    /**
     * Message
     */
    private string $message = 'Processing completed successfully.';

    /**
     * Output Data
     */
    private array $data = [];

    /**
     * Generated Files
     */
    private array $files = [];

    /**
     * Validation / Runtime Errors
     */
    private array $errors = [];

    /**
     * Warnings
     */
    private array $warnings = [];

    /**
     * Statistics
     */
    private array $stats = [];

    /**
     * Processing Successful?
     */
    public function success(): bool
    {
        return $this->success;
    }

    /**
     * Mark Failed
     */
    public function fail(
        string $message
    ): self {

        $this->success = false;

        $this->message = $message;

        return $this;

    }

    /**
     * Set Message
     */
    public function message(
        string $message
    ): self {

        $this->message = $message;

        return $this;

    }

    /**
     * Set Data
     */
    public function data(
        array $data
    ): self {

        $this->data = $data;

        return $this;

    }

    /**
     * Add File
     */
    public function addFile(
        string $file
    ): self {

        $this->files[] = $file;

        return $this;

    }

    /**
     * Add Warning
     */
    public function addWarning(
        string $warning
    ): self {

        $this->warnings[] = $warning;

        return $this;

    }

    /**
     * Add Error
     */
    public function addError(
        string $error
    ): self {

        $this->errors[] = $error;

        return $this;

    }

    /**
     * Statistics
     */
    public function stats(
        array $stats
    ): self {

        $this->stats = $stats;

        return $this;

    }

    /**
     * Export Result
     */
    public function toArray(): array
    {
        return [

            'success' => $this->success,

            'message' => $this->message,

            'data' => $this->data,

            'files' => $this->files,

            'warnings' => $this->warnings,

            'errors' => $this->errors,

            'stats' => $this->stats,

        ];
    }
}