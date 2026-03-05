<?php

namespace App\Livewire\DebitNotes;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Consultant;
use App\Models\DebitNote;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;

class DebitNoteList extends BaseComponent
{
    use WithPagination;
    
    public string $search = '';
    public string $statusFilter = '';
    
    public bool $showDrawer = false;
    public bool $isEditing = false;
    public ?int $editingId = null;
    
    public array $form = [
        'client_id' => '',
        'consultant_id' => '',
        'note_number' => '',
        'amount' => '',
        'period_from' => '',
        'period_to' => '',
        'status' => 'draft',
        'notes' => '',
    ];

    protected function getPermission(): string
    {
        return 'debit_notes.view';
    }

    protected function rules(): array
    {
        return [
            'form.client_id' => 'required|exists:clients,id',
            'form.consultant_id' => 'nullable|exists:consultants,id',
            'form.note_number' => ['required', 'string', 'max:50', Rule::unique('debit_notes', 'note_number')->ignore($this->editingId)],
            'form.amount' => 'required|numeric|min:0',
            'form.period_from' => 'nullable|date',
            'form.period_to' => 'nullable|date|after_or_equal:form.period_from',
            'form.status' => 'required|in:draft,sent,paid',
            'form.notes' => 'nullable|string|max:2000',
        ];
    }

    protected function messages(): array
    {
        return [
            'form.client_id.required' => 'Изберете клиент.',
            'form.note_number.required' => 'Номерът на нотата е задължителен.',
            'form.amount.required' => 'Сумата е задължителна.',
        ];
    }

    public function openCreateDrawer(): void
    {
        $this->resetForm();
        $this->form['note_number'] = $this->generateNoteNumber();
        $this->isEditing = false;
        $this->editingId = null;
        $this->showDrawer = true;
    }

    public function openEditDrawer(int $id): void
    {
        $note = DebitNote::findOrFail($id);
        $this->editingId = $id;
        $this->isEditing = true;
        $this->form = [
            'client_id' => $note->client_id,
            'consultant_id' => $note->consultant_id ?? '',
            'note_number' => $note->note_number,
            'amount' => $note->amount,
            'period_from' => $note->period_from?->format('Y-m-d'),
            'period_to' => $note->period_to?->format('Y-m-d'),
            'status' => $note->status,
            'notes' => $note->notes ?? '',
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
            'client_id' => '',
            'consultant_id' => '',
            'note_number' => '',
            'amount' => '',
            'period_from' => '',
            'period_to' => '',
            'status' => 'draft',
            'notes' => '',
        ];
        $this->resetValidation();
    }

    protected function generateNoteNumber(): string
    {
        $year = now()->year;
        $count = DebitNote::whereYear('created_at', $year)->count() + 1;
        return sprintf('DN-%d-%04d', $year, $count);
    }

    public function saveNote(): void
    {
        $this->validate();

        $note = DebitNote::create([
            'client_id' => $this->form['client_id'],
            'consultant_id' => $this->form['consultant_id'] ?: null,
            'note_number' => $this->form['note_number'],
            'amount' => $this->form['amount'],
            'period_from' => $this->form['period_from'] ?: null,
            'period_to' => $this->form['period_to'] ?: null,
            'status' => $this->form['status'],
            'notes' => $this->form['notes'] ?: null,
            'created_by' => auth()->id(),
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'entity_type' => 'DebitNote',
            'entity_id' => $note->id,
            'new_values' => $note->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Дебитната нота е създадена.');
        $this->closeDrawer();
    }

    public function updateNote(): void
    {
        $this->validate();

        $note = DebitNote::findOrFail($this->editingId);
        $oldValues = $note->toArray();

        $note->update([
            'client_id' => $this->form['client_id'],
            'consultant_id' => $this->form['consultant_id'] ?: null,
            'note_number' => $this->form['note_number'],
            'amount' => $this->form['amount'],
            'period_from' => $this->form['period_from'] ?: null,
            'period_to' => $this->form['period_to'] ?: null,
            'status' => $this->form['status'],
            'notes' => $this->form['notes'] ?: null,
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'entity_type' => 'DebitNote',
            'entity_id' => $note->id,
            'old_values' => $oldValues,
            'new_values' => $note->fresh()->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Дебитната нота е обновена.');
        $this->closeDrawer();
    }

    public function sendNote(int $id): void
    {
        $note = DebitNote::findOrFail($id);
        $note->update(['status' => 'sent', 'sent_at' => now()]);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'send',
            'entity_type' => 'DebitNote',
            'entity_id' => $note->id,
            'new_values' => ['status' => 'sent'],
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Дебитната нота е изпратена.');
    }

    public function markAsPaid(int $id): void
    {
        $note = DebitNote::findOrFail($id);
        $note->update(['status' => 'paid', 'paid_at' => now()]);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'mark_paid',
            'entity_type' => 'DebitNote',
            'entity_id' => $note->id,
            'new_values' => ['status' => 'paid'],
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Дебитната нота е маркирана като платена.');
    }

    public function delete(int $id): void
    {
        $this->authorize('debit_notes.delete');
        
        $key = 'debit-note-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Твърде много опити.');
            return;
        }
        RateLimiter::hit($key, 60);

        $note = DebitNote::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'DebitNote',
            'entity_id' => $note->id,
            'old_values' => $note->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $note->delete();
        $this->dispatch('notify', type: 'success', message: 'Дебитната нота е изтрита.');
    }

    public function render()
    {
        $query = DebitNote::with(['client', 'consultant']);
        
        if (auth()->user()->hasRole('consultant')) {
            $query->where('consultant_id', auth()->id());
        }

        $notes = $query
            ->when($this->search, fn($q) => $q->where('note_number', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $clients = Client::orderBy('name')->get(['id', 'name']);
        $consultants = Consultant::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('livewire.debit-notes.debit-note-list', compact('notes', 'clients', 'consultants'))->layout('layouts.portal');
    }
}