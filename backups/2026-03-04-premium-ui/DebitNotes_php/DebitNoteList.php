<?php

namespace App\Livewire\DebitNotes;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\DebitNote;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class DebitNoteList extends BaseComponent
{
    use WithPagination;
    
    public $search = '';
    public $statusFilter = '';

    protected function getPermission(): string
    {
        return 'debit_notes.view';
    }

    public function render()
    {
        $query = DebitNote::with(['client', 'consultant']);
        
        // Consultants only see their own debit notes
        if (auth()->user()->hasRole('consultant')) {
            $query->where('consultant_id', auth()->id());
        }

        $notes = $query
            ->when($this->search, fn($q) => $q->where('note_number', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('livewire.debit-notes.debit-note-list', compact('notes'))->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('debit_notes.delete');
        
        $key = 'debit-note-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $note = DebitNote::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'DebitNote',
            'entity_id' => $note->id,
            'old_values' => $note->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $note->delete();
        $this->dispatch('notify', type: 'success', message: 'Дебитната нота е изтрита.');
    }
}
