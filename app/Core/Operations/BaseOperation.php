<?php

namespace App\Core\Operations;

abstract class BaseOperation
{
    /**
     * Every operation must implement its own business logic.
     */
    abstract public function execute(mixed $request): mixed;
}