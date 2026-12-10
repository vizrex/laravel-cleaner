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
use Throwable;

class Cleanup extends Command
{
    private const AUTH_COMMAND = 'auth:clear-resets';

    /** Options that map to a "<option>:clear" command. */
    private const CLEAR_OPTIONS = ['cache', 'config', 'debugbar', 'route', 'view', 'session', 'log'];

    protected $signature = 'app:cleanup {--all} {--auth} {--cache} {--config} {--debugbar} {--route} {--view} {--session} {--log}';

    protected $description = 'Cleans cache, sessions, debugbar, views and other things';

    public function handle(): int
    {
        $status = self::SUCCESS;

        foreach ($this->commandsToExecute() as $command) {
            if (! $this->getApplication()->has($command)) {
                $this->line(__('laravel-cleaner::strings.not_found', ['command' => $command]), null, 'v');

                continue;
            }

            if (! $this->execSubCommand($command)) {
                $status = self::FAILURE;
            }
        }

        return $status;
    }

    /**
     * The commands selected by the given options. Passing no option, or --all, selects every command.
     *
     * @return list<string>
     */
    private function commandsToExecute(): array
    {
        $selected = array_values(array_filter(
            self::CLEAR_OPTIONS,
            fn (string $option): bool => (bool) $this->option($option),
        ));

        $auth = (bool) $this->option('auth');

        if ($this->option('all') || (! $auth && $selected === [])) {
            $auth = true;
            $selected = self::CLEAR_OPTIONS;
        }

        $commands = array_map(fn (string $option): string => "{$option}:clear", $selected);

        return $auth ? [self::AUTH_COMMAND, ...$commands] : $commands;
    }

    /**
     * Run a command, reporting a failure without stopping the remaining ones.
     */
    private function execSubCommand(string $command): bool
    {
        try {
            if ($this->call($command) === self::SUCCESS) {
                return true;
            }

            $this->error(__('laravel-cleaner::strings.command_failed', ['command' => $command]));
        } catch (Throwable $e) {
            $this->error(__('laravel-cleaner::strings.command_failed', ['command' => $command]));
            $this->error($e->getMessage());
        }

        return false;
    }
}
