<?php

namespace App\Livewire\Offers;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Consultant;
use App\Models\Offer;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;

class OfferList extends BaseComponent
{
    use WithPagination;
    
    public string $search = '';
    public string $statusFilter = '';
    public ?int $consultantFilter = null;

    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?Offer $editing = null;

    public array $form = [
        'client_id' => null,
        'consultant_id' => null,
        'product' => '',
        'type' => 'auto',
        'amount' => 0,
        'status' => 'pending',
        'notes' => '',
    ];

    protected function getPermission(): string
    {
        return 'offers.view';
    }

    protected function rules(): array
    {
        return [
            'form.client_id' => ['required', 'exists:clients,id'],
            'form.consultant_id' => ['required', 'exists:consultants,id'],
            'form.product' => ['required', 'string', 'max:255'],
            'form.type' => ['required', Rule::in(['auto', 'property', 'travel', 'health'])],
            'form.amount' => ['required', 'numeric', 'min:0'],
            'form.status' => ['required', Rule::in(['pending', 'sent', 'approved', 'rejected'])],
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

    public function render()
    {
        $query = Offer::with(['client', 'consultant']);
        
        if (auth()->user()->hasRole('consultant')) {
            $query->where('consultant_id', auth()->id());
        }

        $offers = $query
            ->when($this->search, fn($q) => $q->whereHas('client', fn($sq) => $sq->where('name', 'like', '%' . $this->sanitizeLike($this->search) . '%')))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->consultantFilter, fn($q) => $q->where('consultant_id', $this->consultantFilter))
            ->latest()
            ->paginate(15);

        return view('livewire.offers.offer-list', [
            'offers' => $offers,
            'clients' => Client::orderBy('name')->get(['id', 'name']),
            'consultants' => Consultant::orderBy('name')->get(['id', 'name']),
        ])->layout('layouts.portal');
    }

    public function openCreateDrawer(): void
    {
        $this->authorize('offers.create');
        $this->resetForm();
        $this->isEditing = false;
        $this->showDrawer = true;
    }

    public function openEditDrawer(int $offerId): void
    {
        $this->authorize('offers.update');
        $offer = Offer::findOrFail($offerId);
        $this->editing = $offer;
        $this->form = [
            'client_id' => $offer->client_id,
            'consultant_id' => $offer->consultant_id,
            'product' => $offer->product,
            'type' => $offer->type,
            'amount' => $offer->amount,
            'status' => $offer->status,
            'notes' => $offer->notes,
        ];
        $this->isEditing = true;
        $this->showDrawer = true;
    }

    public function saveOffer(): void
    {
        $this->authorize('offers.create');
        $data = $this->validate()['form'];
        Offer::create($data);
        $this->closeDrawer();
        $this->dispatch('notify', type: 'success', message: 'Офертата е създадена.');
    }

    public function updateOffer(): void
    {
        if (!$this->editing) {
            return;
        }
        $this->authorize('offers.update');
        $data = $this->validate()['form'];
        $this->editing->update($data);
        $this->closeDrawer();
        $this->dispatch('notify', type: 'success', message: 'Офертата е обновена.');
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
            'product' => '',
            'type' => 'auto',
            'amount' => 0,
            'status' => 'pending',
            'notes' => '',
        ];
    }

    public function delete($id)
    {
        $this->authorize('offers.delete');
        
        $key = 'offer-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $offer = Offer::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'Offer',
            'entity_id' => $offer->id,
            'old_values' => $offer->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $offer->delete();
        $this->dispatch('notify', type: 'success', message: 'Офертата е изтрита.');
    }
}
