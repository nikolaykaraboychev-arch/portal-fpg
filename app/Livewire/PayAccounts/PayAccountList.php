<?php

namespace App\Livewire\PayAccounts;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\PayAccount;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class PayAccountList extends BaseComponent
{
    use WithPagination;
    
    public $search = '';
    public $statusFilter = '';

    protected function getPermission(): string
    {
        return 'pay_accounts.view';
    }

    public function render()
    {
        $query = PayAccount::with(['client', 'consultant']);
        
        // Consultants only see their own pay accounts
        if (auth()->user()->hasRole('consultant')) {
            $query->whereHas('client', fn($q) => $q->where('consultant_id', auth()->id()));
        }

        $accounts = $query
            ->when($this->search, fn($q) => $q->whereHas('client', fn($sq) => $sq->where('name', 'like', '%' . $this->sanitizeLike($this->search) . '%')))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('livewire.pay-accounts.pay-account-list', compact('accounts'))->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('pay_accounts.delete');
        
        $key = 'pay-account-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $account = PayAccount::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'PayAccount',
            'entity_id' => $account->id,
            'old_values' => $account->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $account->delete();
        $this->dispatch('notify', type: 'success', message: 'Платежният акаунт е изтрит.');
    }
}
