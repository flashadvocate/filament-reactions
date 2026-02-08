<?php

namespace Flashadvocate\FilamentReactions\Concerns;

use Flashadvocate\FilamentReactions\Models\Reaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasReactions
{
    public function reactions(): MorphMany
    {
        return $this->morphMany(Reaction::class, 'reactable');
    }

    public function toggleReaction(string $reaction, Model $user): void
    {
        $allowed = config('filament-reactions.allowed', []);

        if (! in_array($reaction, $allowed)) {
            return;
        }

        $existing = $this->reactions()
            ->where('reactor_type', $user->getMorphClass())
            ->where('reactor_id', $user->getKey())
            ->where('reaction', $reaction)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            $this->reactions()->create([
                'reactor_type' => $user->getMorphClass(),
                'reactor_id' => $user->getKey(),
                'reaction' => $reaction,
            ]);
        }
    }

    public function reactionSummary(?Model $currentUser = null): array
    {
        $this->loadMissing('reactions.reactor');

        $summary = [];

        foreach ($this->reactions as $reaction) {
            $emoji = $reaction->reaction;

            if (! isset($summary[$emoji])) {
                $summary[$emoji] = [
                    'count' => 0,
                    'reacted_by_current_user' => false,
                    'reactor_names' => [],
                ];
            }

            $summary[$emoji]['count']++;

            $name = $reaction->reactor?->name ?? 'Unknown';
            $summary[$emoji]['reactor_names'][] = $name;

            if ($currentUser && $reaction->reactor_id === $currentUser->getKey()
                && $reaction->reactor_type === $currentUser->getMorphClass()) {
                $summary[$emoji]['reacted_by_current_user'] = true;
            }
        }

        return $summary;
    }
}
