<?php

namespace App\Livewire\Policies;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Consultant;
use App\Models\Policy;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;

class PolicyList extends BaseComponent
{
    use WithPagination;
    
    public string $search = '';
    public string $statusFilter = '';
    public ?int $consultantFilter = null;
    public ?string $companyFilter = null;

    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?Policy $editing = null;

    public array $form = [
        'client_id' => null,
        'consultant_id' => null,
        'company' => '',
        'product' => '',
        'policy_number' => '',
        'start_date' => '',
        'end_date' => '',
        'installment' => 0,
        'payments_count' => 0,
        'amount' => 0,
        'amount_total' => 0,
        'status' => 'active',
        'type' => 'auto',
        'notes' => '',
    ];

    protected function getPermission(): string
    {
        return 'policies.view';
    }

    protected function rules(): array
    {
        return [
            'form.client_id' => ['required', 'exists:clients,id'],
            'form.consultant_id' => ['required', 'exists:consultants,id'],
            'form.company' => ['required', 'string', 'max:255'],
            'form.product' => ['required', 'string', 'max:255'],
            'form.policy_number' => ['required', 'string', 'max:255', Rule::unique('policies', 'policy_number')->ignore($this->editing?->id)],
            'form.start_date' => ['required', 'date'],
            'form.end_date' => ['required', 'date', 'after_or_equal:form.start_date'],
            'form.installment' => ['required', 'numeric'],
            'form.payments_count' => ['required', 'integer', 'min:0'],
            'form.amount' => ['required', 'numeric'],
            'form.amount_total' => ['required', 'numeric'],
            'form.status' => ['required', Rule::in(['active', 'expiring', 'expired'])],
            'form.type' => ['required', Rule::in(['auto', 'property', 'travel', 'health'])],
            'form.notes' => ['nullable', 'string'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingConsultantFilter(): void
    {
        $this->resetPage();
    }

    public function updatingCompanyFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Policy::with('client');
        
        if (auth()->user()->hasRole('consultant')) {
            $query->whereHas('client', fn($q) => $q->where('consultant_id', auth()->id()));
        }

        $policies = $query
            ->when($this->search, fn($q) => $q->where('policy_number', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->consultantFilter, fn($q) => $q->whereHas('client', fn($cq) => $cq->where('consultant_id', $this->consultantFilter)))
            ->when($this->companyFilter, fn($q) => $q->where('company', $this->companyFilter))
            ->latest()
            ->paginate(15);

        return view('livewire.policies.policy-list', [
            'policies' => $policies,
            'clients' => Client::orderBy('name')->get(['id', 'name']),
            'consultants' => Consultant::orderBy('name')->get(['id', 'name']),
            'companies' => Policy::distinct()->pluck('company')->filter()->values(),
        ])->layout('layouts.portal');
    }

    public function openCreateDrawer(): void
    {
        $this->authorize('policies.create');
        $this->resetForm();
        $this->isEditing = false;
        $this->showDrawer = true;
    }

    public function openEditDrawer(int $policyId): void
    {
        $this->authorize('policies.update');
        $policy = Policy::findOrFail($policyId);
        $this->editing = $policy;
        $this->form = [
            'client_id' => $policy->client_id,
            'consultant_id' => $policy->consultant_id,
            'company' => $policy->company,
            'product' => $policy->product,
            'policy_number' => $policy->policy_number,
            'start_date' => $policy->start_date?->format('Y-m-d'),
            'end_date' => $policy->end_date?->format('Y-m-d'),
            'installment' => $policy->installment,
            'payments_count' => $policy->payments_count,
            'amount' => $policy->amount,
            'amount_total' => $policy->amount_total,
            'status' => $policy->status,
            'type' => $policy->type,
            'notes' => $policy->notes ?? '',
        ];
        $this->isEditing = true;
        $this->showDrawer = true;
    }

    public function savePolicy(): void
    {
        $this->authorize('policies.create');
        $data = $this->validate()['form'];
        Policy::create($data);
        $this->closeDrawer();
        $this->dispatch('notify', type: 'success', message: 'Полисата е създадена.');
    }

    public function updatePolicy(): void
    {
        if (!$this->editing) {
            return;
        }
        $this->authorize('policies.update');
        $data = $this->validate()['form'];
        $this->editing->update($data);
        $this->closeDrawer();
        $this->dispatch('notify', type: 'success', message: 'Полисата е обновена.');
    }

    public function closeDrawer(): void
    {
        $this->showDrawer = false;
        $this->isEditing = false;
        $this->editing = null;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->form = [
            'client_id' => null,
            'consultant_id' => auth()->id(),
            'company' => '',
            'product' => '',
            'policy_number' => '',
            'start_date' => '',
            'end_date' => '',
            'installment' => 0,
            'payments_count' => 0,
            'amount' => 0,
            'amount_total' => 0,
            'status' => 'active',
            'type' => 'auto',
            'notes' => '',
        ];
    }

    public function delete($id)
    {
        $this->authorize('policies.delete');
        
        $key = 'policy-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $policy = Policy::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'Policy',
            'entity_id' => $policy->id,
            'old_values' => $policy->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $policy->delete();
        $this->dispatch('notify', type: 'success', message: 'Полисата е изтрита.');
    }
}
