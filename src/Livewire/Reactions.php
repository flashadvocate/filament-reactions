<?php

namespace Flashadvocate\FilamentReactions\Livewire;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class Reactions extends Component
{
    public Model $record;

    public array $summary = [];

    public function mount(): void
    {
        $this->refreshSummary();
    }

    public function toggle(string $reaction): void
    {
        $this->record->toggleReaction($reaction, auth()->user());
        $this->record->unsetRelation('reactions');
        $this->refreshSummary();
    }

    public function render()
    {
        return view('filament-reactions::livewire.reactions');
    }

    protected function refreshSummary(): void
    {
        $this->summary = $this->record->reactionSummary(auth()->user());
    }
}
