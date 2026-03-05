<?php

namespace App\Console\Commands;

use App\Models\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ImportErpClients extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'erp:import-clients {--chunk=250 : Number of records to process per chunk} {--dry-run : Simulate the import without persisting data}';

    /**
     * The console command description.
     */
    protected $description = 'Import client records from the ERP (October CMS) database into the portal';

    public function handle(): int
    {
        $source = DB::connection('erp_mysql');
        $chunkSize = (int) $this->option('chunk');
        $dryRun = (bool) $this->option('dry-run');

        if ($chunkSize <= 0) {
            $this->error('Chunk size must be a positive integer.');
            return self::FAILURE;
        }

        $total = $source->table('ac0_erp_clients')->count();
        if ($total === 0) {
            $this->warn('No ERP clients found to import.');
            return self::SUCCESS;
        }

        $this->info("Preparing to import {$total} ERP clients (chunk size: {$chunkSize})" . ($dryRun ? ' [dry-run]' : ''));

        $stats = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        $source->table('ac0_erp_clients')
            ->orderBy('id')
            ->chunkById($chunkSize, function ($records) use (&$stats, $dryRun) {
                foreach ($records as $record) {
                    $normalized = $this->normalizeRecord((array) $record);

                    if ($normalized === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    if ($dryRun) {
                        $stats['created']++;
                        continue;
                    }

                    $existing = Client::where('egn', $normalized['egn'])->first();

                    if ($existing) {
                        $existing->fill($normalized);
                        Client::withoutTimestamps(fn () => $existing->save());
                        $stats['updated']++;
                    } else {
                        $client = new Client();
                        $client->fill($normalized);
                        $client->created_at = $normalized['created_at'];
                        $client->updated_at = $normalized['updated_at'];
                        Client::withoutTimestamps(fn () => $client->save());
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

    private function normalizeRecord(array $record): ?array
    {
        $name = trim($record['name'] ?? '') ?: 'Клиент #' . $record['id'];
        $rawEgn = trim($record['egn'] ?? '');
        $egn = $rawEgn !== '' ? $rawEgn : 'MISSING-' . $record['id'];

        $phone = trim($record['phone'] ?? '');
        $email = trim($record['email'] ?? '');

        $normalizedPhone = $phone !== '' ? $phone : '+359000000000';
        $normalizedEmail = $email !== ''
            ? $email
            : sprintf('client%d@import.fpg.local', $record['id']);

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
            'erp_id' => $record['id'] ?? null,
            'name' => $name,
            'egn' => $egn,
            'phone' => $normalizedPhone,
            'email' => $normalizedEmail,
            'birth_date' => null,
            'address' => null,
            'status' => $record['deleted_at'] ? 'inactive' : 'active',
            'consultant_id' => null,
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
}
