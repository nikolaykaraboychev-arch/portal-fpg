<?php

namespace App\Livewire\FpgDirectory;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\FpgEmployee;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class EmployeeList extends BaseComponent
{
    use WithPagination;
    
    public $search = '';
    public $departmentFilter = '';

    protected function getPermission(): string
    {
        return 'employees.view';
    }

    public function render()
    {
        $employees = FpgEmployee::when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->sanitizeLike($this->search) . '%'))
            ->when($this->departmentFilter, fn($q) => $q->where('department', $this->departmentFilter))
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(20);

        return view('livewire.fpg-directory.employee-list', compact('employees'))->layout('layouts.portal');
    }

    public function delete($id)
    {
        $this->authorize('employees.delete');
        
        $key = 'employee-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts.');
            return;
        }
        RateLimiter::hit($key, 60);

        $employee = FpgEmployee::findOrFail($id);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'entity_type' => 'FpgEmployee',
            'entity_id' => $employee->id,
            'old_values' => $employee->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $employee->delete();
        $this->dispatch('notify', type: 'success', message: 'Служителът е изтрит.');
    }
}
