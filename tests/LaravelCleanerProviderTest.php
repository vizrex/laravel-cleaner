<?php

namespace Vizrex\LaravelCleaner\Tests;

use Illuminate\Support\Facades\Artisan;

class LaravelCleanerProviderTest extends TestCase
{
    public function test_it_registers_the_commands(): void
    {
        $commands = Artisan::all();

        $this->assertArrayHasKey('app:cleanup', $commands);
        $this->assertArrayHasKey('session:clear', $commands);
        $this->assertArrayHasKey('log:clear', $commands);
    }

    public function test_it_loads_the_translations(): void
    {
        $this->assertSame('Log files cleared!', __('laravel-cleaner::strings.cleared', ['type' => 'Log']));
    }
}
