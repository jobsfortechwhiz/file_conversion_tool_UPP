<?php

declare(strict_types=1);

namespace App\Engine\Factory;

use App\Engine\Contracts\ProcessorInterface;
use App\Engine\Registry\ProcessorRegistry;
use RuntimeException;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform (UPP)
 * --------------------------------------------------------------------------
 * Processor Factory
 *
 * Responsible ONLY for creating processor instances.
 *
 * It does NOT know processor aliases.
 * It does NOT know processor implementations.
 *
 * Everything comes from ProcessorRegistry.
 */

final class ProcessorFactory
{
    /**
     * Registry
     */
    private ProcessorRegistry $registry;

    /**
     * Constructor
     */
    public function __construct(
        ProcessorRegistry $registry
    ) {
        $this->registry = $registry;
    }

    /**
     * Create Processor
     */
    public function create(
        string $alias
    ): ProcessorInterface {

        $class = $this->registry->resolve($alias);

        if (!class_exists($class)) {

            throw new RuntimeException(
                "Processor class '{$class}' not found."
            );

        }

        $processor = new $class();

        if (!$processor instanceof ProcessorInterface) {

            throw new RuntimeException(
                "'{$class}' must implement ProcessorInterface."
            );

        }

        return $processor;
    }
}