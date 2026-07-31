<?php

namespace App\Modules\Shared;

abstract class BaseOperation
{ 
    protected JsonValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonValidator();
    }

    protected function validate(string $json): array
    {
        return $this->validator->validate($json);
    }

    abstract public function execute(BaseRequest $request): BaseResult;
    protected function hasErrors(array $errors): bool
    {
        return !empty($errors);
    }
}