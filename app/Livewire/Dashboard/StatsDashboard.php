<?php

namespace App\Livewire\Dashboard;

use App\Livewire\BaseComponent;
use App\Models\Consultant;
use App\Models\DashboardStat;
use Carbon\Carbon;

class StatsDashboard extends BaseComponent
{
    public $period = '';

    protected function getPermission(): string
    {
        return 'stats.view';
    }

    public function mount()
    {
        $this->period = Carbon::now()->format('Y-m');
    }

    public function render()
    {
        $topSales = DashboardStat::with('consultant')
            ->where('period', $this->period . '-01')
            ->where('metric', 'sales')
            ->orderBy('value', 'desc')
            ->take(5)
            ->get();

        $topCommissions = DashboardStat::with('consultant')
            ->where('period', $this->period . '-01')
            ->where('metric', 'commissions')
            ->orderBy('value', 'desc')
            ->take(5)
            ->get();

        $topPolicies = DashboardStat::with('consultant')
            ->where('period', $this->period . '-01')
            ->where('metric', 'policies')
            ->orderBy('value', 'desc')
            ->take(5)
            ->get();

        return view('livewire.dashboard.stats-dashboard', compact('topSales', 'topCommissions', 'topPolicies'))->layout('layouts.portal');
    }
}
