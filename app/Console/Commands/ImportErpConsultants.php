<?php

namespace App\Console\Commands;

use App\Models\Consultant;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ImportErpConsultants extends Command
{
    protected $signature = 'erp:import-consultants {--chunk=200} {--dry-run}';

    protected $description = 'Import consultants from the ERP backend users table';

    public function handle(): int
    {
        $source = DB::connection('erp_mysql');
        $chunkSize = (int) $this->option('chunk') ?: 200;
        $dryRun = (bool) $this->option('dry-run');

        $total = $source->table('backend_users')->count();
        if ($total === 0) {
            $this->warn('No backend users found in ERP database.');
            return self::SUCCESS;
        }

        $this->info("Preparing to import {$total} consultants" . ($dryRun ? ' [dry-run]' : ''));

        $stats = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        $source->table('backend_users')
            ->orderBy('id')
            ->chunkById($chunkSize, function ($records) use (&$stats, $dryRun) {
                foreach ($records as $record) {
                    $normalized = $this->normalizeRecord((array) $record);

                    if ($normalized === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    [$payload, $email] = $normalized;

                    if ($dryRun) {
                        $exists = Consultant::where('email', $email)->exists();
                        $stats[$exists ? 'updated' : 'created']++;
                        continue;
                    }

                    $consultant = Consultant::where('email', $email)->first();

                    if ($consultant) {
                        $consultant->fill($payload);
                        Consultant::withoutTimestamps(fn () => $consultant->save());
                        $stats['updated']++;
                    } else {
                        $consultant = new Consultant();
                        $consultant->fill($payload);
                        $consultant->created_at = $payload['created_at'];
                        $consultant->updated_at = $payload['updated_at'];
                        Consultant::withoutTimestamps(fn () => $consultant->save());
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
        $email = trim($record['email'] ?? '');
        if ($email === '') {
            return null;
        }

        $first = trim($record['first_name'] ?? '');
        $last = trim($record['last_name'] ?? '');
        $name = trim($first . ' ' . $last);
        if ($name === '') {
            $name = $record['login'] ?? $email;
        }

        $status = (!empty($record['deleted_at']) || empty($record['is_activated'])) ? 'inactive' : 'active';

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

        $payload = [
            'erp_id' => $record['id'] ?? null,
            'name' => $name,
            'email' => $email,
            'phone' => '+359000000000',
            'photo' => null,
            'status' => $status,
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];

        return [$payload, $email];
    }
}
