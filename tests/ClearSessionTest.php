<?php

namespace Vizrex\LaravelCleaner\Tests;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Artisan;
use Mockery\MockInterface;

class ClearSessionTest extends TestCase
{
    public function test_it_deletes_the_session_files(): void
    {
        $first = $this->createStorageFile('framework/sessions/first');
        $second = $this->createStorageFile('framework/sessions/second');
        $gitignore = $this->createStorageFile('framework/sessions/.gitignore');

        $this->assertSame(0, Artisan::call('session:clear'));
        $this->assertFileDoesNotExist($first);
        $this->assertFileDoesNotExist($second);
        $this->assertFileExists($gitignore);
        $this->assertStringContainsString('Session files cleared!', Artisan::output());
    }

    public function test_it_uses_the_configured_session_directory(): void
    {
        mkdir($this->storage.'/custom');
        config(['session.files' => $this->storage.'/custom']);

        $custom = $this->createStorageFile('custom/session');
        $default = $this->createStorageFile('framework/sessions/session');

        $this->assertSame(0, Artisan::call('session:clear'));
        $this->assertFileDoesNotExist($custom);
        $this->assertFileExists($default);
    }

    public function test_it_clears_nothing_for_other_session_drivers(): void
    {
        config(['session.driver' => 'database']);

        $session = $this->createStorageFile('framework/sessions/session');

        $this->assertSame(0, Artisan::call('session:clear'));
        $this->assertFileExists($session);

        $output = Artisan::output();
        $this->assertStringContainsString('No sessions were cleared', $output);
        $this->assertStringNotContainsString('Session files cleared!', $output);
    }

    public function test_it_fails_when_the_session_directory_is_missing(): void
    {
        config(['session.files' => $this->storage.'/missing']);

        $this->assertSame(1, Artisan::call('session:clear'));
        $this->assertStringContainsString('Session directory not found', Artisan::output());
    }

    public function test_it_fails_when_a_file_cannot_be_deleted(): void
    {
        $session = $this->createStorageFile('framework/sessions/session');

        $this->partialMock(Filesystem::class, function (MockInterface $mock) {
            $mock->shouldReceive('delete')->once()->andReturnFalse();
        });

        $this->assertSame(1, Artisan::call('session:clear'));

        $output = Artisan::output();
        $this->assertStringContainsString('Could not delete '.$session, $output);
        $this->assertStringNotContainsString('Session files cleared!', $output);
    }
}
