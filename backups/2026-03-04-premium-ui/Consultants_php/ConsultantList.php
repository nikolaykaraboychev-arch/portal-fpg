<?php

namespace App\Livewire\Consultants;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Consultant;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class ConsultantList extends BaseComponent
{
    use WithPagination;
    
    public $search = '';

    protected function getPermission(): string
    {
        return 'consultants.view';
    }

    public function render()
    {
        $consultants = Consultant::when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->orderBy('name')
            ->paginate(20);

        return view('livewire.consultants.consultant-list', compact('consultants'))->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('consultants.delete');
        
        $key = 'consultant-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $consultant = Consultant::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'Consultant',
            'entity_id' => $consultant->id,
            'old_values' => $consultant->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $consultant->delete();
        $this->dispatch('notify', type: 'success', message: 'Консултантът е изтрит.');
    }
}
