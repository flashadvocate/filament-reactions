<?php

namespace Flashadvocate\FilamentReactions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Reaction extends Model
{
    protected $fillable = [
        'reactable_type',
        'reactable_id',
        'reactor_type',
        'reactor_id',
        'reaction',
    ];

    public function getTable(): string
    {
        return config('filament-reactions.table', 'model_reactions');
    }

    public function reactable(): MorphTo
    {
        return $this->morphTo();
    }

    public function reactor(): MorphTo
    {
        return $this->morphTo();
    }
}
