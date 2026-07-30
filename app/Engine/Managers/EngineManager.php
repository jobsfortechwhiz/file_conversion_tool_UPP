<?php

declare(strict_types=1);

namespace App\Engine\Managers;

use Throwable;
use App\Engine\Factory\ProcessorFactory;
use App\Engine\Jobs\ProcessingJob;
use App\Engine\Requests\ProcessingRequest;
use App\Engine\Results\ProcessingResult;

/**
 * --------------------------------------------------------------------------
 * Universal Processing Platform (UPP)
 * --------------------------------------------------------------------------
 *
 * Engine Manager
 *
 * Every controller communicates ONLY with this class.
 *
 * Responsibilities:
 *  - Create Processing Job
 *  - Create Processor
 *  - Validate Request
 *  - Execute Processor
 *  - Handle Exceptions
 */

final class EngineManager
{
    /**
     * Processor Factory
     */
    private ProcessorFactory $factory;

    /**
     * Constructor
     */
    public function __construct(
        ProcessorFactory $factory
    ) {
        $this->factory = $factory;
    }

    /**
     * Execute Processing Pipeline
     */
    public function run(
        ProcessingRequest $request
    ): ProcessingResult {

        $job = new ProcessingJob(
            $request->processor
        );

        $job->start();

        try {

            $processor = $this->factory->create(
                $request->processor
            );

            if (!$processor->validate($request)) {

                $job->fail();

                return (new ProcessingResult())
                    ->fail('Processor validation failed.');

            }

            $result = $processor->process($request);

            $job->complete();

            return $result;

        } catch (Throwable $exception) {

            $job->fail();

            return (new ProcessingResult())
                ->fail($exception->getMessage());

        }

    }
}