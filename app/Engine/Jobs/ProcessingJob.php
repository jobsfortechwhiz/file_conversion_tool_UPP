<?php

declare(strict_types=1);

namespace App\Engine\Jobs;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform (UPP)
 * --------------------------------------------------------------------------
 * Processing Job
 *
 * Tracks execution lifecycle.
 *
 * This class intentionally DOES NOT store
 * request data or processing results.
 */

final class ProcessingJob
{
    /**
     * Job Identifier
     */
    private string $id;

    /**
     * Processor Alias
     */
    private string $processor;

    /**
     * Job Status
     */
    private string $status = 'created';

    /**
     * Creation Timestamp
     */
    private readonly float $createdAt;

    /**
     * Start Timestamp
     */
    private ?float $startedAt = null;

    /**
     * Finish Timestamp
     */
    private ?float $finishedAt = null;

    /**
     * Constructor
     */
    public function __construct(
        string $processor
    ) {
        $this->id = uniqid('job_', true);

        $this->processor = strtolower(trim($processor));

        $this->createdAt = microtime(true);
    }

    /**
     * Job ID
     */
    public function id(): string
    {
        return $this->id;
    }

    /**
     * Processor Alias
     */
    public function processor(): string
    {
        return $this->processor;
    }

    /**
     * Status
     */
    public function status(): string
    {
        return $this->status;
    }

    /**
     * Start Job
     */
    public function start(): void
    {
        $this->status = 'running';

        $this->startedAt = microtime(true);
    }

    /**
     * Complete Job
     */
    public function complete(): void
    {
        $this->status = 'completed';

        $this->finishedAt = microtime(true);
    }

    /**
     * Fail Job
     */
    public function fail(): void
    {
        $this->status = 'failed';

        $this->finishedAt = microtime(true);
    }

    /**
     * Execution Time
     */
    public function executionTime(): float
    {
        if (
            $this->startedAt === null ||
            $this->finishedAt === null
        ) {
            return 0;
        }

        return round(
            $this->finishedAt - $this->startedAt,
            6
        );
    }

    /**
     * Export
     */
    public function toArray(): array
    {
        return [

            'id' => $this->id,

            'processor' => $this->processor,

            'status' => $this->status,

            'createdAt' => $this->createdAt,

            'startedAt' => $this->startedAt,

            'finishedAt' => $this->finishedAt,

            'executionTime' => $this->executionTime(),

        ];
    }
}