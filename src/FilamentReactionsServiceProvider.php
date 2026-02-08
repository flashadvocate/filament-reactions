<?php

namespace Flashadvocate\FilamentReactions;

use Composer\InstalledVersions;
use Flashadvocate\FilamentReactions\Livewire\Reactions;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentReactionsServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-reactions';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_model_reactions_table');
    }

    public function packageBooted(): void
    {
        if ($this->isLivewireV4()) {
            Livewire::addNamespace('filament-reactions', classNamespace: __NAMESPACE__ . '\\Livewire');
        } else {
            Livewire::component('filament-reactions::reactions', Reactions::class);
        }
    }

    protected function isLivewireV4(): bool
    {
        return version_compare(
            InstalledVersions::getVersion('livewire/livewire') ?? '0.0',
            '4.0',
            '>='
        );
    }
}
