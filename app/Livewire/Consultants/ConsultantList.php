<?php

namespace App\Livewire\Consultants;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Consultant;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;

class ConsultantList extends BaseComponent
{
    use WithPagination;
    
    public string $search = '';
    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?int $editingId = null;
    
    // Form fields
    public array $form = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'photo' => '',
        'notes' => '',
        'is_active' => true,
    ];

    protected function getPermission(): string
    {
        return 'consultants.view';
    }

    protected function rules(): array
    {
        return [
            'form.name' => 'required|string|min:2|max:255',
            'form.email' => ['nullable', 'email', 'max:255', Rule::unique('consultants', 'email')->ignore($this->editingId)],
            'form.phone' => 'nullable|string|max:50',
            'form.photo' => 'nullable|string|max:500',
            'form.notes' => 'nullable|string|max:2000',
            'form.is_active' => 'boolean',
        ];
    }

    public function openCreateDrawer(): void
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->editingId = null;
        $this->showDrawer = true;
    }

    public function openEditDrawer(int $id): void
    {
        $consultant = Consultant::findOrFail($id);
        $this->editingId = $id;
        $this->isEditing = true;
        $this->form = [
            'name' => $consultant->name,
            'email' => $consultant->email ?? '',
            'phone' => $consultant->phone ?? '',
            'photo' => $consultant->photo ?? '',
            'notes' => $consultant->notes ?? '',
            'is_active' => $consultant->is_active,
        ];
        $this->showDrawer = true;
    }

    public function closeDrawer(): void
    {
        $this->showDrawer = false;
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->form = [
            'name' => '',
            'email' => '',
            'phone' => '',
            'photo' => '',
            'notes' => '',
            'is_active' => true,
        ];
        $this->resetValidation();
    }

    public function saveConsultant(): void
    {
        $this->validate();

        $consultant = Consultant::create([
            'name' => $this->form['name'],
            'email' => $this->form['email'] ?: null,
            'phone' => $this->form['phone'] ?: null,
            'photo' => $this->form['photo'] ?: null,
            'notes' => $this->form['notes'] ?: null,
            'is_active' => $this->form['is_active'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'entity_type' => 'Consultant',
            'entity_id' => $consultant->id,
            'new_values' => $consultant->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Консултантът е създаден.');
        $this->closeDrawer();
    }

    public function updateConsultant(): void
    {
        $this->validate();

        $consultant = Consultant::findOrFail($this->editingId);
        $oldValues = $consultant->toArray();

        $consultant->update([
            'name' => $this->form['name'],
            'email' => $this->form['email'] ?: null,
            'phone' => $this->form['phone'] ?: null,
            'photo' => $this->form['photo'] ?: null,
            'notes' => $this->form['notes'] ?: null,
            'is_active' => $this->form['is_active'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'entity_type' => 'Consultant',
            'entity_id' => $consultant->id,
            'old_values' => $oldValues,
            'new_values' => $consultant->fresh()->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Консултантът е обновен.');
        $this->closeDrawer();
    }

    public function delete(int $id): void
    {
        $this->authorize('consultants.delete');
        
        $key = 'consultant-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Твърде много опити за изтриване.');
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

    public function render()
    {
        $consultants = Consultant::when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->withCount('clients')
            ->orderBy('name')
            ->paginate(20);

        return view('livewire.consultants.consultant-list', compact('consultants'))->layout('layouts.portal');
    }
}