<?php

use Livewire\Livewire;
use Saade\FilamentLaravelLog\Pages\ViewLog;

it('opens without a selected file', function () {
    Livewire::test(ViewLog::class)
        ->assertSet('logFile', null)
        ->assertSet('logDate', now()->toDateString())
        ->assertNotNotified();
});

it('opens a linked file, also of another day', function () {
    $path = $this->createFile('logs/jobs/import-2026-01-05.log', 'Old error');

    Livewire::withQueryParams(['file' => 'jobs/import-2026-01-05.log'])
        ->test(ViewLog::class)
        ->assertSet('logFile', $path)
        ->assertSet('logDate', null)
        ->assertSee('import-2026-01-05.log')
        ->assertNotNotified()
        ->call('refresh')
        ->assertDispatched('logContentUpdated', content: 'Old error');
});

it('tells that a linked file does not exist anymore', function () {
    Livewire::withQueryParams(['file' => 'jobs/deleted.log'])
        ->test(ViewLog::class)
        ->assertSet('logFile', null)
        ->assertNotified(__('log::filament-laravel-log.page.file_not_found.title'));
});

it('does not open linked files that the page does not list', function (string $file) {
    $this->createFile('.env', 'PASSWORD=1');
    $this->createFile('logs/secret.log', 'Excluded');

    Livewire::withQueryParams(['file' => $file])
        ->test(ViewLog::class)
        ->assertSet('logFile', null);
})->with(['../.env', 'jobs/../../.env', 'secret.log', 'jobs', '.', "jobs\0"]);

it('neither reads nor clears a file outside of the log directories', function (string $method) {
    $env = $this->createFile('.env', 'PASSWORD=1');

    Livewire::test(ViewLog::class)
        ->set('logFile', $this->root . '/logs/../.env')
        ->call($method)
        ->assertSet('logFile', null)
        ->assertNotDispatched('logContentUpdated', content: 'PASSWORD=1');

    expect(file_get_contents($env))->toBe('PASSWORD=1');
})->with(['refresh', 'clear']);

it('clears a listed file', function () {
    $path = $this->createFile('logs/laravel.log', 'Error');

    Livewire::test(ViewLog::class)
        ->set('logFile', $path)
        ->call('clear')
        ->assertDispatched('logContentUpdated', content: '');

    expect(file_get_contents($path))->toBe('');
});

it('translates the search field of the editor', function (string $locale, string $label, string $counter) {
    app()->setLocale($locale);

    Livewire::test(ViewLog::class)
        ->assertSee($label)
        ->assertActionExists('search')
        ->assertActionDisabled('search');

    expect(app(ViewLog::class)->getSearchMessages())
        ->toHaveKey('$0 of $1', $counter)
        ->each->not->toContain('filament-laravel-log');
})->with([
    ['en', 'Search', '$0 of $1'],
    ['de', 'Suchen', '$0 von $1'],
]);
