# Filament Reactions

Emoji reaction pills for Filament resource pages. Add lightweight emoji reactions to any Eloquent model and display them as interactive pills on Filament edit/view pages.

## Installation

```bash
composer require flashadvocate/filament-reactions
```

Publish and run the migration:

```bash
php artisan vendor:publish --tag=filament-reactions-migrations
php artisan migrate
```

## Setup

### Register the plugin

Add `FilamentReactionsPlugin` to each Filament panel that needs reactions:

```php
use Flashadvocate\FilamentReactions\FilamentReactionsPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugin(FilamentReactionsPlugin::make())
        // ...
}
```

### Prepare your model

Add the `HasReactions` trait to any model you want to be reactable:

```php
use Flashadvocate\FilamentReactions\Concerns\HasReactions;

class Post extends Model
{
    use HasReactions;
}
```

### Add to a Filament resource

Use the `Reactions` Livewire component in your resource form schema:

```php
use Flashadvocate\FilamentReactions\Livewire\Reactions;
use Filament\Schemas\Components\Livewire;

public static function form(Schema $schema): Schema
{
    return $schema->components([
        // your fields...
        Livewire::make(Reactions::class),
    ]);
}
```

## Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=filament-reactions-config
```

```php
return [
    // Database table name
    'table' => 'model_reactions',

    // Allowed emoji reactions
    'allowed' => ['👍', '👎', '❤️', '➕'],
];
```

## License

MIT
