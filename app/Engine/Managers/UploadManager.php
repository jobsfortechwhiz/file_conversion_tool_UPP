<?php

declare(strict_types=1);

namespace App\Engine\Managers;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * --------------------------------------------------------------------------
 * Upload Manager
 * --------------------------------------------------------------------------
 *
 * Responsible ONLY for accepting uploaded files.
 *
 * It does NOT process files.
 *
 * It does NOT validate processors.
 *
 * It only stores uploaded files.
 */

final class UploadManager
{
    /**
     * Upload Directory
     */
    private string $uploadPath;

    public function __construct(
        ?string $uploadPath = null
    ) {
        $this->uploadPath = $uploadPath
            ?? WRITEPATH . 'uploads/';
    }

    /**
     * Store Uploaded File
     */
    public function store(
        UploadedFile $file
    ): string {

        if (!$file->isValid()) {
            throw new \RuntimeException(
                $file->getErrorString()
            );
        }

        $newName = $file->getRandomName();

        $file->move(
            $this->uploadPath,
            $newName
        );

        return $this->uploadPath . $newName;
    }

    /**
     * Store Multiple Files
     */
    public function storeMany(
        array $files
    ): array {

        $stored = [];

        foreach ($files as $file) {

            $stored[] = $this->store($file);

        }

        return $stored;
    }
}   