<?php

namespace App\Livewire\Clients;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Consultant;
use Carbon\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;

class ClientList extends BaseComponent
{
    use WithPagination;
    
    public string $search = '';
    public string $statusFilter = '';
    public string $consultantFilter = '';
    public array $selected = [];
    public bool $selectPage = false;
    public array $pageClientIds = [];

    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?Client $editingClient = null;

    public array $form = [
        'name' => '',
        'egn' => '',
        'phone' => '',
        'email' => '',
        'status' => 'active',
        'consultant_id' => null,
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'consultantFilter' => ['except' => ''],
    ];

    protected array $validationAttributes = [
        'form.name' => 'Име',
        'form.egn' => 'ЕГН',
        'form.phone' => 'Телефон',
        'form.email' => 'Имейл',
        'form.status' => 'Статус',
    ];

    protected function getPermission(): string 
    {
        return 'clients.view';
    }

    protected function rules(): array
    {
        $clientId = $this->editingClient->id ?? null;

        return [
            'form.name' => ['required', 'string', 'max:255'],
            'form.egn' => ['required', 'string', 'max:50', Rule::unique('clients', 'egn')->ignore($clientId)],
            'form.phone' => ['required', 'string', 'max:50'],
            'form.email' => ['required', 'email', 'max:255'],
            'form.status' => ['required', Rule::in(['active', 'inactive'])],
            'form.consultant_id' => ['nullable', 'exists:consultants,id'],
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

    public function resetFilters(): void
    {
        $this->search = '';
        $this->statusFilter = '';
        $this->resetSelection();
        $this->resetPage();
    }

    public function resetSelection(): void
    {
        $this->selected = [];
        $this->selectPage = false;
    }

    public function updatedSelectPage($value): void
    {
        if ($value) {
            $this->selected = $this->pageClientIds;
        } else {
            $this->selected = [];
        }
    }

    public function updatedSelected(): void
    {
        $this->selectPage = !empty($this->pageClientIds)
            && empty(array_diff($this->pageClientIds, $this->selected));
    }

    public function openCreateDrawer(): void
    {
        $this->authorize('clients.create');
        $this->resetForm();
        $this->isEditing = false;
        $this->showDrawer = true;
    }

    public function openEditDrawer(int $clientId): void
    {
        $this->authorize('clients.update');
        $client = Client::findOrFail($clientId);
        $this->editingClient = $client;
        $this->form = [
            'name' => $client->name,
            'egn' => $client->egn,
            'phone' => $client->phone,
            'email' => $client->email,
            'status' => $client->status,
            'consultant_id' => $client->consultant_id,
        ];
        $this->isEditing = true;
        $this->showDrawer = true;
    }

    public function saveClient(): void
    {
        $this->authorize('clients.create');
        $data = $this->validate()['form'];

        $client = Client::create($data);
        $this->dispatch('notify', type: 'success', message: 'Клиентът е създаден.');
        $this->closeDrawer();
        $this->editingClient = null;
        $this->resetForm();
    }

    public function updateClient(): void
    {
        if (!$this->editingClient) {
            return;
        }

        $this->authorize('clients.update');
        $data = $this->validate()['form'];
        $this->editingClient->update($data);
        $this->dispatch('notify', type: 'success', message: 'Клиентът е обновен.');
        $this->closeDrawer();
        $this->editingClient = null;
        $this->resetForm();
    }

    public function closeDrawer(): void
    {
        $this->showDrawer = false;
        $this->isEditing = false;
    }

    private function resetForm(): void
    {
        $this->form = [
            'name' => '',
            'egn' => '',
            'phone' => '',
            'email' => '',
            'status' => 'active',
            'consultant_id' => null,
        ];
    }

    public function render()
    {
        $query = auth()->user()->hasRole('consultant') 
            ? Client::where('consultant_id', auth()->id())
            : Client::query();

        $clients = $query
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->consultantFilter, fn($q) => $q->where('consultant_id', $this->consultantFilter))
            ->with('consultant')
            ->latest()
            ->paginate(20);

        $this->pageClientIds = $clients->pluck('id')->map(fn($id) => (string) $id)->toArray();
        $this->selectPage = !empty($this->pageClientIds)
            && empty(array_diff($this->pageClientIds, $this->selected));
        
        $stats = [
            'total' => Client::count(),
            'active' => Client::where('status', 'active')->count(),
            'inactive' => Client::where('status', 'inactive')->count(),
            'newThisMonth' => Client::whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->count(),
        ];

        $statusFilters = [
            ['value' => 'active', 'label' => 'Активни', 'description' => 'Всички активни клиенти'],
            ['value' => 'inactive', 'label' => 'Неактивни', 'description' => 'Временно спрени клиенти'],
        ];

        $consultants = Consultant::orderBy('name')->get(['id', 'name']);
        
        $hasSelection = !empty($this->selected);
        $selectedCount = count($this->selected);
            
        return view('livewire.clients.client-list', compact('clients', 'stats', 'statusFilters', 'consultants', 'hasSelection', 'selectedCount'))
            ->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('clients.delete');
        
        $key = 'client-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts. Please wait.');
            return;
        }
        RateLimiter::hit($key, 60);

        $client = Client::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'Client',
            'entity_id' => $client->id,
            'old_values' => $client->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $client->delete();
        $this->dispatch('notify', type: 'success', message: 'Клиентът е изтрит.');
    }
}
