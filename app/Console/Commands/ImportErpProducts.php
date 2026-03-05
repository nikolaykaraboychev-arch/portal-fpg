<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ImportErpProducts extends Command
{
    protected $signature = 'erp:import-products {--chunk=200} {--dry-run}';

    protected $description = 'Import product catalog (companies, product types) from the ERP database';

    public function handle(): int
    {
        $source = DB::connection('erp_mysql');
        $chunkSize = max((int) $this->option('chunk'), 50);
        $dryRun = (bool) $this->option('dry-run');

        $total = $source->table('ac0_erp_products')->count();
        if ($total === 0) {
            $this->warn('No ERP products found.');
            return self::SUCCESS;
        }

        $this->info("Preparing to import {$total} ERP products" . ($dryRun ? ' [dry-run]' : ''));

        $companies = $this->loadCompanies($source);
        $types = $this->loadProductTypes($source);

        $stats = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        $source->table('ac0_erp_products')
            ->orderBy('id')
            ->chunkById($chunkSize, function ($records) use (&$stats, $dryRun, $companies, $types) {
                foreach ($records as $record) {
                    $record = (array) $record;
                    $payload = $this->mapPayload($record, $companies, $types);

                    if ($payload === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    if ($dryRun) {
                        $exists = Product::where('name', $payload['name'])
                            ->where('company', $payload['company'])
                            ->exists();
                        $stats[$exists ? 'updated' : 'created']++;
                        continue;
                    }

                    $product = Product::where('name', $payload['name'])
                        ->where('company', $payload['company'])
                        ->first();

                    if ($product) {
                        $product->fill($payload);
                        Product::withoutTimestamps(fn () => $product->save());
                        $stats['updated']++;
                    } else {
                        $product = new Product();
                        $product->fill($payload);
                        $product->created_at = $payload['created_at'];
                        $product->updated_at = $payload['updated_at'];
                        Product::withoutTimestamps(fn () => $product->save());
                        $stats['created']++;
                    }
                }
            });

        $this->components->bulletList([
            "Created: {$stats['created']}",
            "Updated: {$stats['updated']}",
            "Skipped: {$stats['skipped']}",
        ]);

        return self::SUCCESS;
    }

    private function loadCompanies($source): array
    {
        return $source->table('ac0_erp_companies')
            ->pluck('name', 'id')
            ->map(fn ($name) => trim($name ?? ''))
            ->all();
    }

    private function loadProductTypes($source): array
    {
        return $source->table('ac0_erp_product_types')
            ->select('id', 'name', 'sector')
            ->get()
            ->mapWithKeys(fn ($row) => [
                $row->id => [
                    'name' => trim($row->name ?? ''),
                    'sector' => trim($row->sector ?? ''),
                ],
            ])->all();
    }

    private function mapPayload(array $record, array $companies, array $types): ?array
    {
        $name = trim($record['name'] ?? '');
        if ($name === '') {
            return null;
        }

        $company = $companies[$record['company_id']] ?? null;
        $typeInfo = $types[$record['product_type_id']] ?? ['name' => null, 'sector' => null];

        $commission = (float) ($record['percent_commission'] ?? 0);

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
            'name' => $name,
            'company' => $company,
            'type' => $typeInfo['name'] ?? null,
            'sector' => $typeInfo['sector'] ?? null,
            'commission_rate' => $commission,
            'meta' => [
                'erp_product_id' => $record['id'] ?? null,
                'erp_company_id' => $record['company_id'] ?? null,
                'erp_product_type_id' => $record['product_type_id'] ?? null,
            ],
            'is_active' => empty($record['deleted_at']),
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
}
