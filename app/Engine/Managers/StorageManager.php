<?php

declare(strict_types=1);

namespace App\Engine\Managers;

/**
 * --------------------------------------------------------------------------
 * Storage Manager
 * --------------------------------------------------------------------------
 *
 * Handles file existence,
 * deletion,
 * reading,
 * writing.
 */

final class StorageManager
{
    public function exists(
        string $file
    ): bool {

        return is_file($file);

    }

    public function delete(
        string $file
    ): bool {

        if (!$this->exists($file)) {

            return false;

        }

        return unlink($file);

    }

    public function read(
        string $file
    ): string {

        return file_get_contents($file);

    }

    public function write(
        string $file,
        string $content
    ): bool {

        return file_put_contents(
            $file,
            $content
        ) !== false;

    }
}