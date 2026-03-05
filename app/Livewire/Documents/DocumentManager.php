<?php

namespace App\Livewire\Documents;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Document;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class DocumentManager extends BaseComponent
{
    use WithPagination;
    use WithFileUploads;
    
    public string $search = '';
    public string $categoryFilter = '';
    public ?string $piiFilter = null;

    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?Document $editing = null;

    public array $form = [
        'title' => '',
        'client_id' => null,
        'category' => '',
        'has_pii' => false,
        'notes' => '',
    ];

    public $file;

    protected function getPermission(): string
    {
        return 'documents.view';
    }

    protected function rules(): array
    {
        return [
            'form.title' => ['required', 'string', 'max:255'],
            'form.client_id' => ['nullable', 'exists:clients,id'],
            'form.category' => ['required', 'string', 'max:100'],
            'form.has_pii' => ['required', 'boolean'],
            'form.notes' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:10240'], // 10MB max
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingPiiFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Document::with('client');
        
        if (!auth()->user()->hasAnyRole(['admin', 'manager'])) {
            $query->where('user_id', auth()->id())
                  ->orWhere('has_pii', false);
        }

        $documents = $query
            ->when($this->search, fn($q) => $q->where('title', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->categoryFilter, fn($q) => $q->where('category', $this->categoryFilter))
            ->when($this->piiFilter === 'yes', fn($q) => $q->where('has_pii', true))
            ->when($this->piiFilter === 'no', fn($q) => $q->where('has_pii', false))
            ->latest()
            ->paginate(20);

        $categories = Document::distinct()->pluck('category')->filter()->values();

        return view('livewire.documents.document-manager', [
            'documents' => $documents,
            'clients' => Client::orderBy('name')->get(['id', 'name']),
            'categories' => $categories,
        ])->layout('layouts.portal');
    }

    public function openCreateDrawer(): void
    {
        $this->authorize('documents.create');
        $this->resetForm();
        $this->isEditing = false;
        $this->showDrawer = true;
    }

    public function openEditDrawer(int $documentId): void
    {
        $this->authorize('documents.update');
        $document = Document::findOrFail($documentId);
        $this->editing = $document;
        $this->form = [
            'title' => $document->title,
            'client_id' => $document->client_id,
            'category' => $document->category,
            'has_pii' => $document->has_pii,
            'notes' => $document->notes ?? '',
        ];
        $this->isEditing = true;
        $this->showDrawer = true;
    }

    public function saveDocument(): void
    {
        $this->authorize('documents.create');
        $data = $this->validate()['form'];
        
        if ($this->file) {
            $path = $this->file->store('documents', 'local');
            $data['file_path'] = $path;
            $data['file_name'] = $this->file->getClientOriginalName();
            $data['file_size'] = $this->file->getSize();
            $data['mime_type'] = $this->file->getMimeType();
        }
        
        $data['user_id'] = auth()->id();
        
        Document::create($data);
        $this->closeDrawer();
        $this->dispatch('notify', type: 'success', message: 'Документът е създаден.');
    }

    public function updateDocument(): void
    {
        if (!$this->editing) {
            return;
        }
        $this->authorize('documents.update');
        $data = $this->validate()['form'];
        
        if ($this->file) {
            // Delete old file if exists
            if ($this->editing->file_path) {
                Storage::delete($this->editing->file_path);
            }
            $path = $this->file->store('documents', 'local');
            $data['file_path'] = $path;
            $data['file_name'] = $this->file->getClientOriginalName();
            $data['file_size'] = $this->file->getSize();
            $data['mime_type'] = $this->file->getMimeType();
        }
        
        $this->editing->update($data);
        $this->closeDrawer();
        $this->dispatch('notify', type: 'success', message: 'Документът е обновен.');
    }

    public function closeDrawer(): void
    {
        $this->showDrawer = false;
        $this->isEditing = false;
        $this->editing = null;
        $this->file = null;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->form = [
            'title' => '',
            'client_id' => null,
            'category' => '',
            'has_pii' => false,
            'notes' => '',
        ];
    }

    public function delete($id)
    {
        $this->authorize('documents.delete');
        
        $key = 'document-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts. Please wait.');
            return;
        }
        RateLimiter::hit($key, 60);

        $document = Document::findOrFail($id);
        
        // Delete file if exists
        if ($document->file_path) {
            Storage::delete($document->file_path);
        }
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'Document',
            'entity_id' => $document->id,
            'old_values' => ['title' => $document->title, 'has_pii' => $document->has_pii ?? null],
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $document->delete();
        $this->dispatch('notify', type: 'success', message: 'Документът е изтрит.');
    }

    public function download($id)
    {
        $this->authorize('documents.download');
        
        $document = Document::findOrFail($id);
        
        if (!$document->file_path || !Storage::exists($document->file_path)) {
            $this->dispatch('notify', type: 'error', message: 'Файлът не е намерен.');
            return;
        }
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'download',
            'entity_type' => 'Document',
            'entity_id' => $document->id,
            'metadata' => ['file_name' => $document->file_name ?? null],
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        return Storage::download($document->file_path, $document->file_name ?? 'document');
    }
}