<?php

use Livewire\Livewire;
use Saade\FilamentLaravelLog\Pages\ViewLog;
use Saade\FilamentLaravelLog\Tests\Fixtures\AdminPanelProvider;

it('opens without a selected file', function () {
    Livewire::test(ViewLog::class)
        ->assertSet('logFile', null)
        ->assertSet('logDate', now()->toDateString())
        ->assertNotNotified();
});

it('opens a linked file, also of another day', function () {
    $path = $this->log('storage/logs/jobs/import-2026-01-05.log', 'Old error');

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
    AdminPanelProvider::$excludedFilesPatterns = ['*secret*'];

    $this->log('.env', 'PASSWORD=1');
    $this->log('storage/logs/secret.log', 'Excluded');

    Livewire::withQueryParams(['file' => $file])
        ->test(ViewLog::class)
        ->assertSet('logFile', null);
})->with(['../../.env', 'jobs/../../../.env', 'secret.log', 'jobs', '.', "jobs\0"]);

it('translates the search field of the editor', function (string $locale, string $label, string $counter) {
    app()->setLocale($locale);

    Livewire::test(ViewLog::class)
        ->assertSee($label)
        ->assertActionExists('search')
        ->assertActionDisabled('search');

    expect(app(ViewLog::class)->getSearchMessages())
        ->toHaveKey('search-box.search-counter', $counter)
        ->each->not->toContain('filament-laravel-log');
})->with([
    ['en', 'Search', '$0 of $1'],
    ['de', 'Suchen', '$0 von $1'],
]);
