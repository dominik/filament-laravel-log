<?php

namespace Saade\FilamentLaravelLog\Tests;

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Facades\File;
use Orchestra\Testbench\TestCase as Orchestra;
use Saade\FilamentLaravelLog\FilamentLaravelLogPlugin;
use Saade\FilamentLaravelLog\FilamentLaravelLogServiceProvider;

abstract class TestCase extends Orchestra
{
    protected $enablesPackageDiscoveries = true;

    protected string $root;

    protected function setUp(): void
    {
        $this->root = sys_get_temp_dir() . '/filament-laravel-log-' . uniqid();
        mkdir($this->root . '/logs/jobs', recursive: true);
        $this->root = realpath($this->root);

        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->root);

        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [FilamentLaravelLogServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));
        $app['config']->set('cache.default', 'array');
        $app['config']->set('session.driver', 'array');

        Filament::registerPanel(
            fn (): Panel => Panel::make()
                ->default()
                ->id('admin')
                ->path('admin')
                ->plugin(
                    FilamentLaravelLogPlugin::make()
                        ->logDirs([$this->root . '/logs'])
                        ->excludedFilesPatterns(['*secret*'])
                ),
        );
    }

    public function createFile(string $path, string $content): string
    {
        File::put($this->root . '/' . $path, $content);

        return $this->root . '/' . $path;
    }
}
