<?php

namespace App\Livewire\ZkContacts;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\ZkContact;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class ContactList extends BaseComponent
{
    use WithPagination;
    
    public $search = '';
    public $companyFilter = '';

    protected function getPermission(): string
    {
        return 'zk_contacts.view';
    }

    public function render()
    {
        $contacts = ZkContact::when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->companyFilter, fn($q) => $q->where('company', $this->companyFilter))
            ->orderBy('company')
            ->orderBy('name')
            ->paginate(20);

        return view('livewire.zk-contacts.contact-list', compact('contacts'))->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('zk_contacts.delete');
        
        $key = 'zk-contact-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $contact = ZkContact::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'ZkContact',
            'entity_id' => $contact->id,
            'old_values' => $contact->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $contact->delete();
        $this->dispatch('notify', type: 'success', message: 'Контактът е изтрит.');
    }
}
