<?php

namespace Vizrex\LaravelCleaner\Tests;

use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

class CleanupTest extends TestCase
{
    private const ALL_COMMANDS = [
        'auth:clear-resets',
        'cache:clear',
        'config:clear',
        'debugbar:clear',
        'route:clear',
        'view:clear',
        'session:clear',
        'log:clear',
    ];

    /** @var list<string> */
    private array $executed = [];

    /**
     * @return array<string, array{array<string, bool>, list<string>}>
     */
    public static function optionProvider(): array
    {
        return [
            'no option runs everything' => [[], self::ALL_COMMANDS],
            '--all runs everything' => [['--all' => true], self::ALL_COMMANDS],
            '--all wins over other options' => [['--all' => true, '--view' => true], self::ALL_COMMANDS],
            '--auth' => [['--auth' => true], ['auth:clear-resets']],
            '--cache' => [['--cache' => true], ['cache:clear']],
            '--config' => [['--config' => true], ['config:clear']],
            '--debugbar' => [['--debugbar' => true], ['debugbar:clear']],
            '--route' => [['--route' => true], ['route:clear']],
            '--view' => [['--view' => true], ['view:clear']],
            '--session' => [['--session' => true], ['session:clear']],
            '--log' => [['--log' => true], ['log:clear']],
            'several options' => [['--view' => true, '--cache' => true], ['cache:clear', 'view:clear']],
            '--auth with another option' => [['--auth' => true, '--log' => true], ['auth:clear-resets', 'log:clear']],
        ];
    }

    /**
     * @param  array<string, bool>  $options
     * @param  list<string>  $expected
     */
    #[DataProvider('optionProvider')]
    public function test_it_runs_the_selected_commands(array $options, array $expected): void
    {
        $this->fakeCommands(self::ALL_COMMANDS);

        $this->assertSame(0, Artisan::call('app:cleanup', $options));
        $this->assertSame($expected, $this->executed);
    }

    public function test_it_skips_commands_that_are_not_registered(): void
    {
        $this->assertArrayNotHasKey('debugbar:clear', Artisan::all());

        $this->assertSame(0, Artisan::call('app:cleanup', ['--debugbar' => true, '--verbose' => true]));
        $this->assertStringContainsString("debugbar:clear doesn't exist.", Artisan::output());
    }

    public function test_it_only_mentions_missing_commands_in_verbose_mode(): void
    {
        $this->assertSame(0, Artisan::call('app:cleanup', ['--debugbar' => true]));
        $this->assertStringNotContainsString('debugbar:clear', Artisan::output());
    }

    public function test_it_fails_but_continues_when_a_command_fails(): void
    {
        $this->fakeCommands(self::ALL_COMMANDS);
        $this->fakeCommands(['cache:clear'], exitCode: 1);

        $this->assertSame(1, Artisan::call('app:cleanup'));
        $this->assertSame(self::ALL_COMMANDS, $this->executed);
        $this->assertStringContainsString('cache:clear failed.', Artisan::output());
    }

    public function test_it_fails_but_continues_when_a_command_throws(): void
    {
        $this->fakeCommands(self::ALL_COMMANDS);

        Artisan::command('cache:clear', function () {
            throw new RuntimeException('Cache store unavailable');
        });

        $this->assertSame(1, Artisan::call('app:cleanup', ['--cache' => true, '--view' => true]));
        $this->assertSame(['view:clear'], $this->executed);
        $this->assertStringContainsString('Cache store unavailable', Artisan::output());
    }

    /**
     * Replace commands with stubs that record that they were run.
     *
     * @param  list<string>  $names
     */
    private function fakeCommands(array $names, int $exitCode = 0): void
    {
        $executed = &$this->executed;

        foreach ($names as $name) {
            Artisan::command($name, function () use ($name, $exitCode, &$executed) {
                $executed[] = $name;

                return $exitCode;
            });
        }
    }
}
