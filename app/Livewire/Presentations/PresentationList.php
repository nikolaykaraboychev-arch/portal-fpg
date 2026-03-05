<?php

namespace App\Livewire\Presentations;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Presentation;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;

class PresentationList extends BaseComponent
{
    use WithPagination;
    
    public string $search = '';
    public string $typeFilter = '';
    
    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?int $editingId = null;
    
    public array $form = [
        'title' => '',
        'type' => 'product',
        'description' => '',
        'url' => '',
        'duration' => '',
        'is_active' => true,
    ];

    protected function getPermission(): string
    {
        return 'presentations.view';
    }

    protected function rules(): array
    {
        return [
            'form.title' => 'required|string|min:2|max:255',
            'form.type' => 'required|in:product,training,marketing,other',
            'form.description' => 'nullable|string|max:2000',
            'form.url' => 'nullable|url|max:500',
            'form.duration' => 'nullable|integer|min:1',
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
        $presentation = Presentation::findOrFail($id);
        $this->editingId = $id;
        $this->isEditing = true;
        $this->form = [
            'title' => $presentation->title,
            'type' => $presentation->type,
            'description' => $presentation->description ?? '',
            'url' => $presentation->url ?? '',
            'duration' => $presentation->duration ?? '',
            'is_active' => $presentation->is_active,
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
            'title' => '',
            'type' => 'product',
            'description' => '',
            'url' => '',
            'duration' => '',
            'is_active' => true,
        ];
        $this->resetValidation();
    }

    public function savePresentation(): void
    {
        $this->validate();

        $presentation = Presentation::create([
            'title' => $this->form['title'],
            'type' => $this->form['type'],
            'description' => $this->form['description'] ?: null,
            'url' => $this->form['url'] ?: null,
            'duration' => $this->form['duration'] ?: null,
            'is_active' => $this->form['is_active'],
            'created_by' => auth()->id(),
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'entity_type' => 'Presentation',
            'entity_id' => $presentation->id,
            'new_values' => $presentation->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Презентацията е създадена.');
        $this->closeDrawer();
    }

    public function updatePresentation(): void
    {
        $this->validate();

        $presentation = Presentation::findOrFail($this->editingId);
        $oldValues = $presentation->toArray();

        $presentation->update([
            'title' => $this->form['title'],
            'type' => $this->form['type'],
            'description' => $this->form['description'] ?: null,
            'url' => $this->form['url'] ?: null,
            'duration' => $this->form['duration'] ?: null,
            'is_active' => $this->form['is_active'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'entity_type' => 'Presentation',
            'entity_id' => $presentation->id,
            'old_values' => $oldValues,
            'new_values' => $presentation->fresh()->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Презентацията е обновена.');
        $this->closeDrawer();
    }

    public function watch(int $id): void
    {
        $presentation = Presentation::findOrFail($id);
        
        if ($presentation->url) {
            $this->dispatch('redirect', url: $presentation->url);
        } else {
            $this->dispatch('notify', type: 'info', message: 'Няма URL за тази презентация.');
        }
    }

    public function delete(int $id): void
    {
        $this->authorize('presentations.delete');
        
        $key = 'presentation-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Твърде много опити.');
            return;
        }
        RateLimiter::hit($key, 60);

        $presentation = Presentation::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'Presentation',
            'entity_id' => $presentation->id,
            'old_values' => $presentation->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $presentation->delete();
        $this->dispatch('notify', type: 'success', message: 'Презентацията е изтрита.');
    }

    public function render()
    {
        $presentations = Presentation::when($this->search, fn($q) => $q->where('title', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->typeFilter, fn($q) => $q->where('type', $this->typeFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $types = [
            'product' => 'Продукт',
            'training' => 'Обучение',
            'marketing' => 'Маркетинг',
            'other' => 'Друго',
        ];

        return view('livewire.presentations.presentation-list', compact('presentations', 'types'))->layout('layouts.portal');
    }
}