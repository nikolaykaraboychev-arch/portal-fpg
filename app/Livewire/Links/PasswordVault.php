<?php

namespace App\Livewire\Links;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\PasswordEntry;
use Livewire\WithPagination;

class PasswordVault extends BaseComponent
{
    use WithPagination;
    
    public $search = '';
    public $companyFilter = '';
    public $decryptedPassword = null;
    public $showPasswordModal = false;

    protected function getPermission(): string
    {
        return 'passwords.view';
    }

    public function render()
    {
        $passwords = PasswordEntry::when($this->search, function($q) {
                $q->where('service', 'like', '%' . $this->sanitizeLike($this->search) . '%')
                  ->orWhere('username', 'like', '%' . $this->sanitizeLike($this->search) . '%');
            })
            ->when($this->companyFilter, fn($q) => $q->where('company', $this->companyFilter))
            ->orderBy('company')
            ->orderBy('service')
            ->paginate(20);
            
        $companies = PasswordEntry::distinct()->pluck('company');
        
        return view('livewire.links.password-vault', [
            'passwords' => $passwords,
            'companies' => $companies
        ])->layout('layouts.portal');
    }

    public function viewPassword($id)
    {
        $this->authorize('passwords.view');
        
        $entry = PasswordEntry::findOrFail($id);
        
        // Log password view (security audit)
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'view_password',
            'entity_type' => 'PasswordEntry',
            'entity_id' => $entry->id,
            'metadata' => ['service' => $entry->service, 'company' => $entry->company],
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        // Decrypt password (assuming it's encrypted)
        $this->decryptedPassword = $entry->password;
        $this->showPasswordModal = true;
    }

    public function closePasswordModal()
    {
        $this->decryptedPassword = null;
        $this->showPasswordModal = false;
    }
}
