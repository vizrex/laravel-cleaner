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

class ClearLog extends Command
{
    use DeletesFiles;

    protected $signature = 'log:clear';

    protected $description = 'Clear all Laravel log files';

    public function handle(Filesystem $files): int
    {
        return $this->deleteFiles($files, storage_path('logs'), 'laravel*.log', 'Log');
    }
}
