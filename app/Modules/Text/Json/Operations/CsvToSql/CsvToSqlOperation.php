<?php

namespace App\Modules\Text\Json\Operations\CsvToSql;

use App\Modules\Text\Json\Helpers\CsvToSqlHelper;
use App\Modules\Text\Json\Operations\CsvToSql\DTO\CsvToSqlRequest;
use App\Modules\Text\Json\Operations\CsvToSql\DTO\CsvToSqlResult;
use App\Modules\Text\Json\Operations\CsvToSql\Validators\CsvToSqlValidator;

class CsvToSqlOperation
{
    private CsvToSqlValidator $validator;

    public function __construct()
    {
        $this->validator =
            new CsvToSqlValidator();
    }

    public function execute(
        CsvToSqlRequest $request
    ): CsvToSqlResult {

        $errors =
            $this->validator->validate(
                $request->content
            );

        if (!empty($errors)) {

            return new CsvToSqlResult(
                false,
                '',
                $errors
            );
        }

        $helper =
            new CsvToSqlHelper();

        $sql =
            $helper->convert(
                $request->content
            );

        return new CsvToSqlResult(
            true,
            $sql,
            []
        );
    }
}