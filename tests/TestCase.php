<?php

namespace Vizrex\LaravelCleaner\Tests;

use Illuminate\Filesystem\Filesystem;
use Orchestra\Testbench\TestCase as Testbench;
use Vizrex\LaravelCleaner\LaravelCleanerProvider;

abstract class TestCase extends Testbench
{
    /** Temporary storage directory, so the tests never delete anything outside of it. */
    protected string $storage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storage = sys_get_temp_dir().'/laravel-cleaner-'.bin2hex(random_bytes(8));

        $files = new Filesystem;
        $files->makeDirectory($this->storage.'/framework/sessions', 0755, true);
        $files->makeDirectory($this->storage.'/logs', 0755, true);

        $this->app->useStoragePath($this->storage);

        config([
            'session.driver' => 'file',
            'session.files' => $this->storage.'/framework/sessions',
        ]);
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->storage);

        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [LaravelCleanerProvider::class];
    }

    protected function createStorageFile(string $path): string
    {
        $path = $this->storage.'/'.$path;

        (new Filesystem)->put($path, 'test');

        return $path;
    }
}
