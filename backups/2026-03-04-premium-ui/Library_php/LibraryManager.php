<?php

namespace App\Livewire\Library;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\LibraryItem;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class LibraryManager extends BaseComponent
{
    use WithPagination;
    
    public $search = '';
    public $typeFilter = '';

    protected function getPermission(): string
    {
        return 'library.view';
    }

    public function render()
    {
        $items = LibraryItem::when($this->search, fn($q) => $q->where('title', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->typeFilter, fn($q) => $q->where('type', $this->typeFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('livewire.library.library-manager', compact('items'))->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('library.delete');
        
        $key = 'library-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $item = LibraryItem::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'LibraryItem',
            'entity_id' => $item->id,
            'old_values' => $item->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $item->delete();
        $this->dispatch('notify', type: 'success', message: 'Файлът е изтрит от библиотеката.');
    }
}
