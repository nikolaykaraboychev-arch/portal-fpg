<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\Consultant;
use App\Models\Offer;
use App\Models\Policy;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ImportErpDeals extends Command
{
    protected $signature = 'erp:import-deals {--chunk=200} {--dry-run}';

    protected $description = 'Import ERP deals into portal policies + offer history';

    public function handle(): int
    {
        $source = DB::connection('erp_mysql');
        $chunkSize = max((int) $this->option('chunk'), 100);
        $dryRun = (bool) $this->option('dry-run');

        $total = $source->table('ac0_erp_deals')->whereNull('deleted_at')->count();
        if ($total === 0) {
            $this->warn('No ERP deals found.');
            return self::SUCCESS;
        }

        $this->info("Preparing to import {$total} deals" . ($dryRun ? ' [dry-run]' : ''));

        $stats = [
            'policies_created' => 0,
            'policies_updated' => 0,
            'offers_created' => 0,
            'skipped' => 0,
        ];

        $clients = Client::pluck('id', 'erp_id');
        $consultants = Consultant::pluck('id', 'erp_id');

        $companies = $this->loadCompanyMap($source);
        $products = $this->loadProductMap($source);

        $source->table('ac0_erp_deals')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->chunkById($chunkSize, function ($records) use (&$stats, $dryRun, $clients, $consultants, $companies, $products) {
                foreach ($records as $record) {
                    $payload = $this->mapPayload((array) $record, $clients, $consultants, $companies, $products);
                    if ($payload === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    if ($dryRun) {
                        $stats['policies_created']++;
                        $stats['offers_created']++;
                        continue;
                    }

                    $policy = Policy::where('policy_number', $payload['policy_number'])->first();

                    if ($policy) {
                        $policy->fill($payload);
                        Policy::withoutTimestamps(fn () => $policy->save());
                        $stats['policies_updated']++;
                    } else {
                        $policy = new Policy();
                        $policy->fill($payload);
                        $policy->created_at = $payload['created_at'];
                        $policy->updated_at = $payload['updated_at'];
                        Policy::withoutTimestamps(fn () => $policy->save());
                        $stats['policies_created']++;
                    }

                    $offer = new Offer();
                    $offer->client_id = $payload['client_id'];
                    $offer->consultant_id = $payload['consultant_id'];
                    $offer->product = $payload['product'];
                    $offer->type = $payload['type'] ?? 'auto';
                    $offer->amount = $payload['amount'];
                    $offer->status = $payload['status'] === 'active' ? 'approved' : 'rejected';
                    $offer->notes = sprintf('Imported from ERP deal #%s', $payload['meta']['erp_deal_id']);
                    $offer->created_at = $payload['created_at'];
                    $offer->updated_at = $payload['updated_at'];
                    Offer::withoutTimestamps(fn () => $offer->save());
                    $stats['offers_created']++;
                }
            });

        $this->components->bulletList([
            "Policies created: {$stats['policies_created']}",
            "Policies updated: {$stats['policies_updated']}",
            "Offers created: {$stats['offers_created']}",
            "Skipped: {$stats['skipped']}",
        ]);

        return self::SUCCESS;
    }

    private function loadCompanyMap($source): array
    {
        return $source->table('ac0_erp_companies')->pluck('name', 'id')->map(fn ($name) => trim($name ?? ''))->all();
    }

    private function loadProductMap($source): array
    {
        return $source->table('ac0_erp_products')->pluck('company_id', 'id')->all();
    }

    private function resolveCompanyName(array $record, array $companies, array $products): string
    {
        $companyId = $products[$record['product_id']] ?? null;
        return $companies[$companyId] ?? 'Неизвестна компания';
    }

    private function resolveProductName(?int $productId): string
    {
        if (!$productId) {
            return 'Неизвестен продукт';
        }

        return DB::connection('erp_mysql')->table('ac0_erp_products')->where('id', $productId)->value('name') ?? 'Неизвестен продукт';
    }

    private function mapPayload(array $record, $clients, $consultants, array $companies, array $products): ?array
    {
        $clientId = $clients[$record['client_id']] ?? null;
        $consultantId = $consultants[$record['consultant_id']] ?? null;

        if (!$clientId || !$consultantId) {
            return null;
        }

        $policyNumber = $record['document_number'] ?: 'ERP-' . $record['id'];
        $status = $record['is_cancelled'] ? 'expired' : 'active';

        $type = match ($record['insurance_type']) {
            'family', 'individual' => 'health',
            'company' => 'property',
            default => 'auto',
        };

        $amount = $record['prize'] ?? $record['full_prize'] ?? 0;

        try {
            $start = Carbon::parse($record['from']);
        } catch (\Throwable $e) {
            $start = now();
        }

        try {
            $end = Carbon::parse($record['to']);
        } catch (\Throwable $e) {
            $end = $start->copy()->addYear();
        }

        try {
            $createdAt = Carbon::parse($record['created_at']);
        } catch (\Throwable $e) {
            $createdAt = now();
        }

        try {
            $updatedAt = Carbon::parse($record['updated_at']);
        } catch (\Throwable $e) {
            $updatedAt = $createdAt;
        }

        return [
            'client_id' => $clientId,
            'consultant_id' => $consultantId,
            'company' => $this->resolveCompanyName($record, $companies, $products),
            'product' => $this->resolveProductName($record['product_id']),
            'policy_number' => $policyNumber,
            'start_date' => $start,
            'end_date' => $end,
            'installment' => $record['payments_count'] ?? 0,
            'payments_count' => $record['payments_count'] ?? 0,
            'amount' => $amount,
            'amount_total' => $record['full_prize'] ?? $amount,
            'status' => $status,
            'type' => $type,
            'notes' => null,
            'meta' => [
                'erp_deal_id' => $record['id'] ?? null,
                'erp_product_id' => $record['product_id'] ?? null,
                'erp_company_id' => $products[$record['product_id']] ?? null,
                'pay_day' => $record['pay_day'] ?? null,
                'reg_number' => $record['reg_number'] ?? null,
                'document_number' => $record['document_number'] ?? null,
            ],
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
}
