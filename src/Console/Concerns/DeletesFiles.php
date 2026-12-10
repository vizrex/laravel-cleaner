<?php

/*
 * This file is part of vizrex/laravel-cleaner.
 *
 * (c) Vizrex (Private) Limited
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Vizrex\LaravelCleaner\Console\Concerns;

use Illuminate\Filesystem\Filesystem;

trait DeletesFiles
{
    /**
     * Delete the files in a directory that match the pattern, and report the outcome.
     *
     * @param  string  $type  Human readable kind of file, used in messages.
     */
    protected function deleteFiles(Filesystem $files, string $directory, string $pattern, string $type): int
    {
        if (! $files->isDirectory($directory)) {
            $this->error(__('laravel-cleaner::strings.path_not_found', ['type' => $type, 'path' => $directory]));

            return self::FAILURE;
        }

        $status = self::SUCCESS;

        foreach ($files->glob("{$directory}/{$pattern}") as $file) {
            if ($files->isFile($file) && ! $files->delete($file)) {
                $this->error(__('laravel-cleaner::strings.delete_failed', ['path' => $file]));

                $status = self::FAILURE;
            }
        }

        if ($status === self::SUCCESS) {
            $this->info(__('laravel-cleaner::strings.cleared', ['type' => $type]));
        }

        return $status;
    }
}
