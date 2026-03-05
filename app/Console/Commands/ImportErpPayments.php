<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\Commission;
use App\Models\Consultant;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ImportErpPayments extends Command
{
    protected $signature = 'erp:import-payments {--chunk=500} {--dry-run}';

    protected $description = 'Import ERP payments/profits as portal commissions';

    public function handle(): int
    {
        $source = DB::connection('erp_mysql');
        $chunkSize = max((int) $this->option('chunk'), 200);
        $dryRun = (bool) $this->option('dry-run');

        $total = $source->table('ac0_erp_payments')->whereNull('deleted_at')->count();
        if ($total === 0) {
            $this->warn('No ERP payments found.');
            return self::SUCCESS;
        }

        $this->info("Preparing to import {$total} ERP payments" . ($dryRun ? ' [dry-run]' : ''));

        $stats = [
            'commissions_created' => 0,
            'commissions_updated' => 0,
            'skipped' => 0,
        ];

        $clients = Client::pluck('id', 'erp_id');
        $consultants = Consultant::pluck('id', 'erp_id');

        $profits = $source->table('ac0_erp_profits')->get()->groupBy('payment_id');

        $source->table('ac0_erp_payments')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->chunkById($chunkSize, function ($records) use ($clients, $consultants, $profits, &$stats, $dryRun) {
                foreach ($records as $record) {
                    $payload = $this->mapPayload((array) $record, $clients, $consultants, $profits);
                    if ($payload === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    if ($dryRun) {
                        $stats['commissions_created']++;
                        continue;
                    }

                    $commission = Commission::updateOrCreate(
                        [
                            'consultant_id' => $payload['consultant_id'],
                            'client_id' => $payload['client_id'],
                            'period' => $payload['period'],
                            'product' => $payload['product'],
                        ],
                        $payload
                    );

                    $stats['commissions_created']++;
                }
            });

        $this->components->bulletList([
            "Commissions created: {$stats['commissions_created']}",
            "Commissions updated: {$stats['commissions_updated']}",
            "Skipped: {$stats['skipped']}",
        ]);

        return self::SUCCESS;
    }

    private function mapPayload(array $record, $clients, $consultants, $profits)
    {
        $clientId = $clients[$record['client_id']] ?? null;
        $consultantId = $consultants[$record['consultant_id']] ?? null;

        if (!$clientId || !$consultantId) {
            return null;
        }

        $profitRows = $profits[$record['id']] ?? collect();
        $personalResult = (float) $profitRows->sum('amount');
        $percent = (float) $profitRows->avg('percent_commission');

        $premiumIncome = (float) ($record['total_amount'] ?? 0);

        try {
            $period = Carbon::parse($record['due_date'])->startOfMonth();
        } catch (\Throwable $e) {
            $period = now()->startOfMonth();
        }

        return [
            'consultant_id' => $consultantId,
            'client_id' => $clientId,
            'product' => (string) $record['sector'] ?: 'general',
            'period' => $period,
            'premium_income' => $premiumIncome,
            'team_result' => 0,
            'passive_income' => 0,
            'personal_result' => $personalResult,
            'courier' => 0,
            'report_number' => $record['report_id'] ? 'ERP-' . $record['report_id'] : null,
            'paid' => (bool) $record['is_paid'],
            'level' => $percent >= 30 ? 'manager' : ($percent >= 15 ? 'senior' : 'junior'),
        ];
    }
}
