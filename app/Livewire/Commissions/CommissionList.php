<?php

namespace App\Livewire\Commissions;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Commission;
use App\Models\Consultant;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;

class CommissionList extends BaseComponent
{
    use WithPagination;
    
    public string $search = '';
    public string $productFilter = '';
    public ?string $periodFilter = null;
    public ?int $consultantFilter = null;
    public ?string $paidFilter = null;

    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?Commission $editing = null;

    public array $form = [
        'consultant_id' => null,
        'client_id' => null,
        'period' => '',
        'product' => '',
        'report_number' => '',
        'premium_income' => 0,
        'team_result' => 0,
        'passive_income' => 0,
        'personal_result' => 0,
        'courier' => 0,
        'level' => 'junior',
        'paid' => false,
        'notes' => '',
    ];

    protected function getPermission(): string
    {
        return 'commissions.view';
    }

    protected function rules(): array
    {
        return [
            'form.consultant_id' => ['required', 'exists:consultants,id'],
            'form.client_id' => ['nullable', 'exists:clients,id'],
            'form.period' => ['required', 'date_format:Y-m'],
            'form.product' => ['required', 'string', 'max:255'],
            'form.report_number' => ['required', 'string', 'max:255'],
            'form.premium_income' => ['required', 'numeric'],
            'form.team_result' => ['required', 'numeric'],
            'form.passive_income' => ['required', 'numeric'],
            'form.personal_result' => ['required', 'numeric'],
            'form.courier' => ['required', 'numeric'],
            'form.level' => ['required', Rule::in(['junior', 'senior', 'lead', 'manager'])],
            'form.paid' => ['required', 'boolean'],
            'form.notes' => ['nullable', 'string'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingProductFilter(): void
    {
        $this->resetPage();
    }

    public function updatingPeriodFilter(): void
    {
        $this->resetPage();
    }

    public function updatingConsultantFilter(): void
    {
        $this->resetPage();
    }

    public function updatingPaidFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Commission::with('consultant');
        
        // Consultants only see their own commissions
        if (auth()->user()->hasRole('consultant')) {
            $query->where('consultant_id', auth()->id());
        }

        $commissions = $query
            ->when($this->search, fn($q) => $q->whereHas('consultant', fn($sq) => $sq->where('name', 'like', '%' . $this->sanitizeLike($this->search) . '%')))
            ->when($this->productFilter, fn($q) => $q->where('product', $this->productFilter))
            ->when($this->periodFilter, fn($q) => $q->where('period', $this->periodFilter))
            ->orderBy('period', 'desc')
            ->paginate(20);

        return view('livewire.commissions.commission-list', [
            'commissions' => $commissions,
            'clients' => Client::orderBy('name')->get(['id', 'name']),
            'consultants' => Consultant::orderBy('name')->get(['id', 'name']),
        ])->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('commissions.delete');
        
        $key = 'commission-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts. Please wait.');
            return;
        }
        RateLimiter::hit($key, 60);

        $commission = Commission::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'Commission',
            'entity_id' => $commission->id,
            'old_values' => $commission->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $commission->delete();
        $this->dispatch('notify', type: 'success', message: 'Комисионната е изтрита.');
    }

    public function openCreateDrawer(): void
    {
        $this->authorize('commissions.create');
        $this->resetForm();
        $this->isEditing = false;
        $this->showDrawer = true;
    }

    public function openEditDrawer(int $commissionId): void
    {
        $this->authorize('commissions.update');
        $commission = Commission::findOrFail($commissionId);
        $this->editing = $commission;
        $this->form = [
            'consultant_id' => $commission->consultant_id,
            'client_id' => $commission->client_id,
            'period' => $commission->period?->format('Y-m'),
            'product' => $commission->product,
            'report_number' => $commission->report_number,
            'premium_income' => $commission->premium_income,
            'team_result' => $commission->team_result,
            'passive_income' => $commission->passive_income,
            'personal_result' => $commission->personal_result,
            'courier' => $commission->courier,
            'level' => $commission->level,
            'paid' => $commission->paid,
            'notes' => $commission->notes ?? '',
        ];
        $this->isEditing = true;
        $this->showDrawer = true;
    }

    public function saveCommission(): void
    {
        $this->authorize('commissions.create');
        $data = $this->validate()['form'];
        $data['period'] = \Carbon\Carbon::createFromFormat('Y-m', $data['period'])->startOfMonth();
        Commission::create($data);
        $this->closeDrawer();
        $this->dispatch('notify', type: 'success', message: 'Комисионната е създадена.');
    }

    public function updateCommission(): void
    {
        if (!$this->editing) {
            return;
        }
        $this->authorize('commissions.update');
        $data = $this->validate()['form'];
        $data['period'] = \Carbon\Carbon::createFromFormat('Y-m', $data['period'])->startOfMonth();
        $this->editing->update($data);
        $this->closeDrawer();
        $this->dispatch('notify', type: 'success', message: 'Комисионната е обновена.');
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
            'consultant_id' => auth()->id(),
            'client_id' => null,
            'period' => now()->format('Y-m'),
            'product' => '',
            'report_number' => '',
            'premium_income' => 0,
            'team_result' => 0,
            'passive_income' => 0,
            'personal_result' => 0,
            'courier' => 0,
            'level' => 'junior',
            'paid' => false,
            'notes' => '',
        ];
    }
}
