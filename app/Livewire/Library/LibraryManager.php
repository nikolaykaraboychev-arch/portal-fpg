<?php

namespace App\Livewire\Library;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\LibraryItem;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;

class LibraryManager extends BaseComponent
{
    use WithPagination;
    
    public string $search = '';
    public string $typeFilter = '';
    
    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?int $editingId = null;
    
    public array $form = [
        'title' => '',
        'type' => 'document',
        'description' => '',
        'file_path' => '',
        'file_url' => '',
        'is_public' => false,
    ];

    protected function getPermission(): string
    {
        return 'library.view';
    }

    protected function rules(): array
    {
        return [
            'form.title' => 'required|string|min:2|max:255',
            'form.type' => 'required|in:document,video,presentation,spreadsheet,other',
            'form.description' => 'nullable|string|max:2000',
            'form.file_path' => 'nullable|string|max:500',
            'form.file_url' => 'nullable|url|max:500',
            'form.is_public' => 'boolean',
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
        $item = LibraryItem::findOrFail($id);
        $this->editingId = $id;
        $this->isEditing = true;
        $this->form = [
            'title' => $item->title,
            'type' => $item->type,
            'description' => $item->description ?? '',
            'file_path' => $item->file_path ?? '',
            'file_url' => $item->file_url ?? '',
            'is_public' => $item->is_public,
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
            'type' => 'document',
            'description' => '',
            'file_path' => '',
            'file_url' => '',
            'is_public' => false,
        ];
        $this->resetValidation();
    }

    public function saveItem(): void
    {
        $this->validate();

        $item = LibraryItem::create([
            'title' => $this->form['title'],
            'type' => $this->form['type'],
            'description' => $this->form['description'] ?: null,
            'file_path' => $this->form['file_path'] ?: null,
            'file_url' => $this->form['file_url'] ?: null,
            'is_public' => $this->form['is_public'],
            'uploaded_by' => auth()->id(),
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'entity_type' => 'LibraryItem',
            'entity_id' => $item->id,
            'new_values' => $item->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Файлът е добавен в библиотеката.');
        $this->closeDrawer();
    }

    public function updateItem(): void
    {
        $this->validate();

        $item = LibraryItem::findOrFail($this->editingId);
        $oldValues = $item->toArray();

        $item->update([
            'title' => $this->form['title'],
            'type' => $this->form['type'],
            'description' => $this->form['description'] ?: null,
            'file_path' => $this->form['file_path'] ?: null,
            'file_url' => $this->form['file_url'] ?: null,
            'is_public' => $this->form['is_public'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'entity_type' => 'LibraryItem',
            'entity_id' => $item->id,
            'old_values' => $oldValues,
            'new_values' => $item->fresh()->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Файлът е обновен.');
        $this->closeDrawer();
    }

    public function openItem(int $id): void
    {
        $item = LibraryItem::findOrFail($id);
        
        if ($item->file_url) {
            $this->dispatch('redirect', url: $item->file_url);
        } elseif ($item->file_path) {
            // For local files, we'd need a download route
            $this->dispatch('notify', type: 'info', message: 'Файлът е наличен на: ' . $item->file_path);
        }
    }

    public function delete(int $id): void
    {
        $this->authorize('library.delete');
        
        $key = 'library-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Твърде много опити.');
            return;
        }
        RateLimiter::hit($key, 60);

        $item = LibraryItem::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'LibraryItem',
            'entity_id' => $item->id,
            'old_values' => $item->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $item->delete();
        $this->dispatch('notify', type: 'success', message: 'Файлът е изтрит от библиотеката.');
    }

    public function render()
    {
        $items = LibraryItem::when($this->search, fn($q) => $q->where('title', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->typeFilter, fn($q) => $q->where('type', $this->typeFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $types = [
            'document' => 'Документ',
            'video' => 'Видео',
            'presentation' => 'Презентация',
            'spreadsheet' => 'Таблица',
            'other' => 'Друго',
        ];

        return view('livewire.library.library-manager', compact('items', 'types'))->layout('layouts.portal');
    }
}