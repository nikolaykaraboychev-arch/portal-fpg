<?php

namespace App\Livewire\Presentations;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Presentation;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class PresentationList extends BaseComponent
{
    use WithPagination;
    
    public $search = '';
    public $typeFilter = '';

    protected function getPermission(): string
    {
        return 'presentations.view';
    }

    public function render()
    {
        $presentations = Presentation::when($this->search, fn($q) => $q->where('title', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->typeFilter, fn($q) => $q->where('type', $this->typeFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('livewire.presentations.presentation-list', compact('presentations'))->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('presentations.delete');
        
        $key = 'presentation-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $presentation = Presentation::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'Presentation',
            'entity_id' => $presentation->id,
            'old_values' => ['title' => $presentation->title, 'type' => $presentation->type],
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $presentation->delete();
        $this->dispatch('notify', type: 'success', message: 'Презентацията е изтрита.');
    }
}
