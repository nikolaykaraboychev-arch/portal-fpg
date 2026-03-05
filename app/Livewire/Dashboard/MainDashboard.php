<?php

namespace App\Livewire\Dashboard;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Consultant;
use App\Models\Commission;
use App\Models\Document;
use App\Models\Offer;
use App\Models\Policy;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MainDashboard extends BaseComponent
{
    public string $dateRange = 'last_30_days';
    public ?int $consultantFilter = null;
    public ?string $productFilter = null;
    public ?string $policyStatus = null;

    protected function getPermission(): string
    {
        return 'dashboard.view';
    }

    public function render()
    {
        $now = Carbon::now();
        [$startDate, $endDate] = $this->dateBounds();

        $totalClients = Client::count();
        $totalConsultants = Consultant::where('status', 'active')->count();

        $policyQuery = Policy::query();
        $commissionQuery = Commission::query();

        if ($startDate) {
            $policyQuery->whereBetween('created_at', [$startDate, $endDate]);
            $commissionQuery->whereBetween('period', [$startDate, $endDate]);
        }

        if ($this->consultantFilter) {
            $policyQuery->where('consultant_id', $this->consultantFilter);
            $commissionQuery->where('consultant_id', $this->consultantFilter);
        }

        if ($this->productFilter) {
            $policyQuery->where('product', $this->productFilter);
        }

        if ($this->policyStatus) {
            $policyQuery->where('status', $this->policyStatus);
        }

        $filteredPolicies = (clone $policyQuery)->count();
        $totalPolicies = Policy::where('status', 'active')->count();

        $documentCount = Document::count();

        $totalCommissions = $commissionQuery->sum('personal_result');
        $monthlyCommissions = $commissionQuery
            ->whereMonth('period', $now->month)
            ->whereYear('period', $now->year)
            ->sum('personal_result');

        $activeUsers = Schema::hasTable('users') ? User::where('is_active', true)->count() : 0;
        $pendingReviews = Schema::hasTable('reviews') ? Review::where('status', 'pending')->count() : 0;
        $totalOffers = Schema::hasTable('offers') ? Offer::count() : 0;
        $conversionRate = $totalOffers > 0 ? round(($filteredPolicies / max($totalOffers, 1)) * 100, 1) : null;

        $recentClients = Client::with('consultant')
            ->latest()
            ->take(5)
            ->get();

        $topConsultants = Consultant::query()
            ->withSum(['commissions' => function ($query) use ($startDate, $endDate) {
                if ($startDate) {
                    $query->whereBetween('period', [$startDate, $endDate]);
                }
            }], 'personal_result')
            ->orderByDesc('commissions_sum_personal_result')
            ->take(5)
            ->get();

        $recentDocuments = Document::with('client:id,name')
            ->latest()
            ->take(5)
            ->get();

        $documentCategories = Document::select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->take(4)
            ->get();

        $recentActivity = AuditLog::with('user:id,name')
            ->latest()
            ->take(6)
            ->get();

        $systemStatus = [
            ['label' => 'Сървър', 'value' => 'Онлайн', 'state' => 'success'],
            ['label' => 'База данни', 'value' => 'Стабилна', 'state' => 'success'],
            ['label' => 'Опашки', 'value' => 'Изчакване', 'state' => 'warning'],
        ];

        $quickActions = [
            ['label' => 'Нов клиент', 'description' => 'Добави запис', 'icon' => '➕', 'route' => 'clients.index'],
            ['label' => 'Нова полица', 'description' => 'Въведи договор', 'icon' => '🛡', 'route' => 'policies.index'],
            ['label' => 'Комисионен отчет', 'description' => 'Добави плащане', 'icon' => '💰', 'route' => 'commissions.index'],
            ['label' => 'Документ', 'description' => 'Качи файл', 'icon' => '📁', 'route' => 'documents.index'],
        ];

        // Module counts with table existence checks
        $offerCount = Schema::hasTable('offers') ? \App\Models\Offer::count() : 0;
        $userCount = Schema::hasTable('users') ? \App\Models\User::count() : 0;
        $reviewCount = Schema::hasTable('reviews') ? \App\Models\Review::count() : 0;
        $marketingCount = Schema::hasTable('marketing') ? \App\Models\Marketing::count() : 0;
        $linkCount = Schema::hasTable('links') ? \App\Models\Link::count() : 0;
        $presentationCount = Schema::hasTable('presentations') ? \App\Models\Presentation::count() : 0;
        $libraryCount = Schema::hasTable('library') ? \App\Models\Library::count() : 0;
        $fpgCount = Schema::hasTable('fpg_directories') ? \App\Models\FpgDirectory::count() : 0;
        $zkCount = Schema::hasTable('zk_contacts') ? \App\Models\ZkContact::count() : 0;
        $contentCount = Schema::hasTable('contents') ? \App\Models\Content::count() : 0;
        $payAccountCount = Schema::hasTable('pay_accounts') ? \App\Models\PayAccount::count() : 0;
        $debitNoteCount = Schema::hasTable('debit_notes') ? \App\Models\DebitNote::count() : 0;
        $auditLogCount = Schema::hasTable('audit_logs') ? \App\Models\AuditLog::count() : 0;

        // Grouped modules
        $modules = [
            'Основни' => [
                ['name' => 'Клиенти', 'icon' => '👥', 'route' => 'clients.index', 'count' => $totalClients, 'color' => 'blue'],
                ['name' => 'Консултанти', 'icon' => '👤', 'route' => 'consultants.index', 'count' => $totalConsultants, 'color' => 'indigo'],
                ['name' => 'Полици', 'icon' => '🛡', 'route' => 'policies.index', 'count' => $totalPolicies, 'color' => 'emerald'],
                ['name' => 'Оферти', 'icon' => '📋', 'route' => 'offers.index', 'count' => $offerCount, 'color' => 'amber'],
                ['name' => 'Комисионни', 'icon' => '💰', 'route' => 'commissions.index', 'count' => $totalCommissions, 'color' => 'green'],
                ['name' => 'Документи', 'icon' => '📁', 'route' => 'documents.index', 'count' => $documentCount, 'color' => 'purple'],
            ],
            'Управление' => [
                ['name' => 'Потребители', 'icon' => '🔐', 'route' => 'users.index', 'count' => $userCount, 'color' => 'slate'],
                ['name' => 'Ревюта', 'icon' => '⭐', 'route' => 'reviews.index', 'count' => $reviewCount, 'color' => 'yellow'],
                ['name' => 'Маркетинг', 'icon' => '📢', 'route' => 'marketing.index', 'count' => $marketingCount, 'color' => 'pink'],
                ['name' => 'Плащания', 'icon' => '💳', 'route' => 'pay-accounts.index', 'count' => $payAccountCount, 'color' => 'teal'],
                ['name' => 'Дебитни бележки', 'icon' => '📄', 'route' => 'debit-notes.index', 'count' => $debitNoteCount, 'color' => 'rose'],
            ],
            'Ресурси' => [
                ['name' => 'Библиотека', 'icon' => '📚', 'route' => 'library.index', 'count' => $libraryCount, 'color' => 'cyan'],
                ['name' => 'Презентации', 'icon' => '🎬', 'route' => 'presentations.index', 'count' => $presentationCount, 'color' => 'violet'],
                ['name' => 'Връзки', 'icon' => '🔗', 'route' => 'links.index', 'count' => $linkCount, 'color' => 'sky'],
                ['name' => 'Съдържание', 'icon' => '📝', 'route' => 'content.index', 'count' => $contentCount, 'color' => 'lime'],
                ['name' => 'FPG Директория', 'icon' => '📇', 'route' => 'fpg-directory.index', 'count' => $fpgCount, 'color' => 'fuchsia'],
                ['name' => 'ZK Контакти', 'icon' => '📞', 'route' => 'zk-contacts.index', 'count' => $zkCount, 'color' => 'red'],
            ],
            'Система' => [
                ['name' => 'Одит', 'icon' => '🔍', 'route' => 'audit.index', 'count' => $auditLogCount, 'color' => 'zinc'],
                ['name' => 'Настройки', 'icon' => '⚙️', 'route' => 'settings.index', 'count' => 0, 'color' => 'gray'],
                ['name' => 'Профил', 'icon' => '🧑', 'route' => 'profile.show', 'count' => 0, 'color' => 'stone'],
                ['name' => 'Доклади', 'icon' => '📊', 'route' => 'reports.index', 'count' => 0, 'color' => 'blue'],
                ['name' => 'Активност', 'icon' => '📈', 'route' => 'activity.index', 'count' => $auditLogCount, 'color' => 'emerald'],
                ['name' => 'Известия', 'icon' => '🔔', 'route' => 'notifications.index', 'count' => 0, 'color' => 'amber'],
            ],
            'Инструменти' => [
                ['name' => 'Калкулатори', 'icon' => '🧮', 'route' => 'calculators.index', 'count' => 0, 'color' => 'orange'],
                ['name' => 'Поддръжка', 'icon' => '🛠️', 'route' => 'maintenance.index', 'count' => 0, 'color' => 'orange'],
                ['name' => 'Архив', 'icon' => '🗂️', 'route' => 'archive.index', 'count' => 0, 'color' => 'slate'],
                ['name' => 'Помощ', 'icon' => '❓', 'route' => 'help.index', 'count' => 0, 'color' => 'cyan'],
                ['name' => 'Изход', 'icon' => '🚪', 'route' => 'logout', 'count' => 0, 'color' => 'red'],
            ],
        ];

        $policiesByCompany = (clone $policyQuery)
            ->select('company', DB::raw('COUNT(*) as total'))
            ->groupBy('company')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $topProducts = (clone $policyQuery)
            ->select('product', DB::raw('COUNT(*) as total'))
            ->groupBy('product')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $premiumTrend = Commission::selectRaw('strftime("%Y-%m", period) as month, SUM(personal_result) as total')
            ->when($startDate, fn ($q) => $q->whereBetween('period', [$startDate->copy()->subMonths(5), $endDate]))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $renewalPipeline = Policy::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $filterMeta = [
            'date_range_label' => $this->dateRangeLabel(),
            'consultants' => Consultant::orderBy('name')->get(['id', 'name']),
            'products' => Policy::select('product')->distinct()->orderBy('product')->pluck('product'),
            'statuses' => ['active', 'expiring', 'expired'],
        ];

        return view('livewire.dashboard.main-dashboard', compact(
            'totalClients',
            'totalConsultants',
            'totalCommissions',
            'totalPolicies',
            'documentCount',
            'monthlyCommissions',
            'recentClients',
            'recentDocuments',
            'recentActivity',
            'topConsultants',
            'documentCategories',
            'modules',
            'activeUsers',
            'pendingReviews',
            'conversionRate',
            'systemStatus',
            'quickActions',
            'policiesByCompany',
            'topProducts',
            'premiumTrend',
            'renewalPipeline',
            'filterMeta'
        ))->layout('layouts.portal');
    }

    private function dateBounds(): array
    {
        return match ($this->dateRange) {
            'last_30_days' => [Carbon::now()->subDays(30), Carbon::now()],
            'last_90_days' => [Carbon::now()->subDays(90), Carbon::now()],
            'this_year' => [Carbon::now()->startOfYear(), Carbon::now()],
            default => [null, null],
        };
    }

    private function dateRangeLabel(): string
    {
        return match ($this->dateRange) {
            'last_30_days' => 'Последни 30 дни',
            'last_90_days' => 'Последни 90 дни',
            'this_year' => 'Тази година',
            default => 'Всички периоди',
        };
    }
}
