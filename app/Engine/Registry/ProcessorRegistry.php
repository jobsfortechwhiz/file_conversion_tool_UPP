<?php

declare(strict_types=1);

namespace App\Engine\Registry;

use RuntimeException;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform (UPP)
 * --------------------------------------------------------------------------
 * Processor Registry
 *
 * Stores all processor registrations.
 *
 * Example:
 *
 * text
 * json.format
 * pdf.merge
 * image.resize
 */

final class ProcessorRegistry
{
    /**
     * Registered processors
     */
    private array $processors = [];

    /**
     * Register processor
     */
    public function register(
        string $alias,
        string $class
    ): self {

        $alias = strtolower(trim($alias));

        $this->processors[$alias] = $class;

        return $this;
    }

    /**
     * Resolve processor class
     */
    public function resolve(
        string $alias
    ): string {

        $alias = strtolower(trim($alias));

        if (!isset($this->processors[$alias])) {

            throw new RuntimeException(
                "Processor '{$alias}' is not registered."
            );

        }

        return $this->processors[$alias];
    }

    /**
     * Check registration
     */
    public function has(
        string $alias
    ): bool {

        return isset(
            $this->processors[
                strtolower(trim($alias))
            ]
        );

    }

    /**
     * Remove processor
     */
    public function unregister(
        string $alias
    ): void {

        unset(
            $this->processors[
                strtolower(trim($alias))
            ]
        );

    }

    /**
     * Return all processors
     */
    public function all(): array
    {
        return $this->processors;
    }

    /**
     * Number of registered processors
     */
    public function count(): int
    {
        return count($this->processors);
    }
}