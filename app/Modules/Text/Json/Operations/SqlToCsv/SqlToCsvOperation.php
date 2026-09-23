<?php

namespace App\Modules\Text\Json\Operations\SqlToCsv;

use App\Modules\Text\Json\Helpers\SqlToCsvHelper;
use App\Modules\Text\Json\Operations\SqlToCsv\DTO\SqlToCsvRequest;
use App\Modules\Text\Json\Operations\SqlToCsv\DTO\SqlToCsvResult;
use App\Modules\Text\Json\Operations\SqlToCsv\Validators\SqlToCsvValidator;

class SqlToCsvOperation
{
    private SqlToCsvValidator $validator;

    public function __construct()
    {
        $this->validator =
            new SqlToCsvValidator();
    }

    public function execute(
        SqlToCsvRequest $request
    ): SqlToCsvResult {

        $errors =
            $this->validator->validate(
                $request->content
            );

        if (!empty($errors)) {

            return new SqlToCsvResult(
                false,
                '',
                $errors
            );
        }

        try {

            $helper =
                new SqlToCsvHelper();

            $csv =
                $helper->convert(
                    $request->content
                );

            return new SqlToCsvResult(
                true,
                $csv,
                []
            );

        } catch (\Throwable $e) {

            return new SqlToCsvResult(
                false,
                '',
                [
                    $e->getMessage()
                ]
            );
        }
    }
}