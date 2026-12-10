<?php

namespace Vizrex\LaravelCleaner\Tests;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Artisan;
use Mockery\MockInterface;

class ClearLogTest extends TestCase
{
    public function test_it_deletes_only_the_laravel_log_files(): void
    {
        $single = $this->createStorageFile('logs/laravel.log');
        $daily = $this->createStorageFile('logs/laravel-2026-01-01.log');
        $other = $this->createStorageFile('logs/worker.log');

        $this->assertSame(0, Artisan::call('log:clear'));
        $this->assertFileDoesNotExist($single);
        $this->assertFileDoesNotExist($daily);
        $this->assertFileExists($other);
        $this->assertStringContainsString('Log files cleared!', Artisan::output());
    }

    public function test_it_fails_when_the_log_directory_is_missing(): void
    {
        rmdir($this->storage.'/logs');

        $this->assertSame(1, Artisan::call('log:clear'));
        $this->assertStringContainsString('Log directory not found', Artisan::output());
    }

    public function test_it_fails_when_a_file_cannot_be_deleted(): void
    {
        $log = $this->createStorageFile('logs/laravel.log');

        $this->partialMock(Filesystem::class, function (MockInterface $mock) {
            $mock->shouldReceive('delete')->once()->andReturnFalse();
        });

        $this->assertSame(1, Artisan::call('log:clear'));
        $this->assertStringContainsString('Could not delete '.$log, Artisan::output());
    }
}
