<?php

namespace App\Livewire\Audit;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Response;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class AuditLogViewer extends Component
{
    use WithPagination;

    public string $search = '';
    public string $actionFilter = '';
    public string $entityFilter = '';
    public ?int $userFilter = null;
    public int $daysFilter = 30;
    public bool $autoRefresh = false;
    public array $selectedLogs = [];
    public bool $selectAll = false;

    // For infinite scroll
    public int $perPage = 25;
    public int $page = 1;
    public bool $useInfiniteScroll = false;
    public bool $hasMorePages = true;

    protected $queryString = [
        'search' => ['except' => ''],
        'actionFilter' => ['except' => ''],
        'entityFilter' => ['except' => ''],
        'autoRefresh' => ['except' => false],
    ];

    public function mount()
    {
        $this->page = request()->query('page', 1);
    }

    public function updatingSearch()
    {
        $this->resetPage();
        $this->page = 1;
    }

    public function updatingActionFilter()
    {
        $this->resetPage();
        $this->page = 1;
    }

    public function updatingEntityFilter()
    {
        $this->resetPage();
        $this->page = 1;
    }

    public function updatingDaysFilter()
    {
        $this->resetPage();
        $this->page = 1;
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedLogs = $this->getCurrentLogIds();
        } else {
            $this->selectedLogs = [];
        }
    }

    public function getCurrentLogIds()
    {
        return $this->getQuery()->pluck('id')->toArray();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->actionFilter = '';
        $this->entityFilter = '';
        $this->userFilter = null;
        $this->daysFilter = 30;
        $this->selectedLogs = [];
        $this->selectAll = false;
        $this->resetPage();
        $this->page = 1;
    }

    public function toggleViewMode()
    {
        $this->useInfiniteScroll = !$this->useInfiniteScroll;
        $this->resetPage();
        $this->page = 1;
    }

    public function loadMore()
    {
        if (!$this->hasMorePages) return;

        $this->page++;
        $logs = $this->getQuery()->paginate($this->perPage, ['*'], 'page', $this->page);
        $this->hasMorePages = $logs->hasMorePages();
    }

    public function toggleAutoRefresh()
    {
        $this->autoRefresh = !$this->autoRefresh;
    }

    #[On('refresh-logs')]
    public function refreshLogs()
    {
        // Auto-refresh triggered by JavaScript timer
    }

    public function exportCsv()
    {
        $logs = $this->getQuery()->get();
        $filename = 'audit-logs-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
        ];

        $columns = ['ID', 'Дата', 'Потребител', 'Email', 'Действие', 'Обект', 'Entity ID', 'IP Адрес', 'URL', 'Метод'];

        $callback = function () use ($logs, $columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for UTF-8
            fputcsv($file, $columns);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->created_at->format('d.m.Y H:i:s'),
                    $log->user?->name ?? 'Система',
                    $log->user?->email ?? '—',
                    $log->action_label,
                    $log->entity_name,
                    $log->entity_id ?? '—',
                    $log->ip_address ?? '—',
                    $log->url ?? '—',
                    $log->method ?? '—',
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function exportExcel()
    {
        // Placeholder for Excel export using maatwebsite/excel
        // Install: composer require maatwebsite/excel
        $this->dispatch('notify', type: 'info', message: 'Excel export изисква maatwebsite/excel пакет. Използвай CSV за сега.');
    }

    public function deleteSelected()
    {
        if (empty($this->selectedLogs)) {
            $this->dispatch('notify', type: 'warning', message: 'Няма избрани записи за изтриване.');
            return;
        }

        $count = count($this->selectedLogs);
        AuditLog::whereIn('id', $this->selectedLogs)->delete();

        $this->selectedLogs = [];
        $this->selectAll = false;
        $this->dispatch('notify', type: 'success', message: "Изтрити {$count} записа.");
    }

    public function deleteOldLogs()
    {
        $cutoffDate = now()->subDays($this->daysFilter);
        $count = AuditLog::where('created_at', '<', $cutoffDate)->count();

        AuditLog::where('created_at', '<', $cutoffDate)->delete();

        $this->dispatch('notify', type: 'success', message: "Изтрити {$count} стари записа (преди {$cutoffDate->format('d.m.Y')}).");
    }

    public function getGeoLocation($ip)
    {
        if (empty($ip) || $ip === '127.0.0.1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return null;
        }

        // Simple cache
        $cacheKey = 'geo_' . $ip;
        if ($cached = cache()->get($cacheKey)) {
            return $cached;
        }

        try {
            // Using ip-api.com (free, no key required for non-commercial)
            $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=country,city,countryCode&lang=bg");
            if ($response) {
                $data = json_decode($response, true);
                if ($data && $data['status'] === 'success') {
                    $result = [
                        'city' => $data['city'] ?? null,
                        'country' => $data['country'] ?? null,
                        'flag' => $data['countryCode'] ?? null,
                    ];
                    cache()->put($cacheKey, $result, now()->addDays(7));
                    return $result;
                }
            }
        } catch (\Exception $e) {
            // Silently fail
        }

        return null;
    }

    protected function getQuery()
    {
        $query = AuditLog::with('user');

        // Apply search
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('user', function ($uq) {
                    $uq->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                })->orWhere('entity_type', 'like', '%' . $this->search . '%')
                  ->orWhere('action', 'like', '%' . $this->search . '%');
            });
        }

        // Apply action filter
        if ($this->actionFilter) {
            $query->where('action', $this->actionFilter);
        }

        // Apply entity filter
        if ($this->entityFilter) {
            $query->where('entity_type', $this->entityFilter);
        }

        // Apply user filter
        if ($this->userFilter) {
            $query->where('user_id', $this->userFilter);
        }

        // Apply date filter
        $query->where('created_at', '>=', now()->subDays($this->daysFilter));

        return $query->orderBy('created_at', 'desc');
    }

    public function render()
    {
        $query = $this->getQuery();

        if ($this->useInfiniteScroll) {
            $logs = $query->paginate($this->perPage * $this->page);
            $this->hasMorePages = $logs->count() >= ($this->perPage * $this->page);
        } else {
            $logs = $query->paginate($this->perPage);
        }

        // Get unique entities and actions for filters
        $entities = AuditLog::select('entity_type')->distinct()->pluck('entity_type');
        $actions = ['create', 'update', 'delete', 'login', 'logout', 'view', 'approve', 'reject'];

        // Calculate stats
        $totalLogs = AuditLog::count();
        $filteredCount = $query->count();

        return view('livewire.audit.audit-log-viewer', [
            'logs' => $logs,
            'entities' => $entities,
            'actions' => $actions,
            'totalLogs' => $totalLogs,
            'filteredCount' => $filteredCount,
        ])->layout('layouts.portal');
    }
}
