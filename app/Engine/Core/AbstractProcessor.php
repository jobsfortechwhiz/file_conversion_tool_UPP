<?php

declare(strict_types=1);

namespace App\Engine\Core;

use App\Engine\Contracts\ProcessorInterface;
use App\Engine\Requests\ProcessingRequest;
use App\Engine\Results\ProcessingResult;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform (UPP)
 * --------------------------------------------------------------------------
 * Base class for every processor.
 *
 * Child processors only need to implement process().
 */

abstract class AbstractProcessor implements ProcessorInterface
{
    /**
     * Processor Name
     */
    protected string $name = '';

    /**
     * Processor Version
     */
    protected string $version = '1.0.0';

    /**
     * Processor Description
     */
    protected string $description = '';

    /**
     * Default validation.
     *
     * Override if a processor needs custom validation.
     */
    public function validate(
        ProcessingRequest $request
    ): bool {
        return true;
    }

    /**
     * Processor Information
     */
    public function info(): array
    {
        return [

            'name' => $this->name,

            'version' => $this->version,

            'description' => $this->description,

        ];
    }

    /**
     * Every processor must implement this.
     */
    abstract public function process(
        ProcessingRequest $request
    ): ProcessingResult;
}