<?php

/*
 * This file is part of vizrex/laravel-cleaner.
 *
 * (c) Vizrex (Private) Limited
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Vizrex\LaravelCleaner\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Vizrex\LaravelCleaner\Console\Concerns\DeletesFiles;

class ClearSession extends Command
{
    use DeletesFiles;

    protected $signature = 'session:clear';

    protected $description = 'Clear all session files';

    public function handle(Filesystem $files): int
    {
        $driver = (string) config('session.driver');

        // "native" is Laravel's alias for the file driver.
        if (! in_array($driver, ['file', 'native'], true)) {
            $this->warn(__('laravel-cleaner::strings.unsupported_driver', ['driver' => $driver]));

            return self::SUCCESS;
        }

        return $this->deleteFiles($files, (string) config('session.files'), '*', 'Session');
    }
}
