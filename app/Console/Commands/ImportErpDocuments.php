<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\Document;
use App\Models\Policy;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ImportErpDocuments extends Command
{
    protected $signature = 'erp:import-documents {--chunk=500} {--dry-run}';

    protected $description = 'Import documents from ERP system_files table and copy binaries into portal storage';

    protected string $uploadsPath;

    protected array $clientsByErp = [];

    protected array $dealPolicies = [];

    public function handle(): int
    {
        $this->uploadsPath = rtrim(env('ERP_UPLOADS_PATH', base_path('import/erp-family/storage/app/uploads/public')), '/');

        $source = DB::connection('erp_mysql');
        $chunkSize = max((int) $this->option('chunk'), 200);
        $dryRun = (bool) $this->option('dry-run');

        $total = $source->table('system_files')->count();
        if ($total === 0) {
            $this->warn('No ERP documents found.');
            return self::SUCCESS;
        }

        $this->clientsByErp = Client::pluck('id', 'erp_id')->filter()->all();
        $this->dealPolicies = $this->buildDealPolicyMap();

        $this->info("Preparing to import {$total} documents" . ($dryRun ? ' [dry-run]' : ''));

        $stats = [
            'created' => 0,
            'updated' => 0,
            'missing_binary' => 0,
            'skipped' => 0,
        ];

        $source->table('system_files')
            ->orderBy('id')
            ->chunkById($chunkSize, function ($records) use (&$stats, $dryRun) {
                foreach ($records as $record) {
                    $record = (array) $record;
                    $payload = $this->mapPayload($record, $stats);

                    if ($payload === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    if ($dryRun) {
                        $stats['created']++;
                        continue;
                    }

                    $document = Document::updateOrCreate(
                        ['erp_id' => $record['id']],
                        $payload
                    );

                    if ($payload['is_missing']) {
                        $stats['missing_binary']++;
                    }

                    $stats['created']++;
                }
            });

        $this->components->bulletList([
            "Documents imported: {$stats['created']}",
            "Missing binaries: {$stats['missing_binary']}",
            "Skipped: {$stats['skipped']}",
        ]);

        return self::SUCCESS;
    }

    private function buildDealPolicyMap(): array
    {
        $map = [];

        Policy::select('id', 'client_id', 'meta')
            ->get()
            ->each(function ($policy) use (&$map) {
                $erpId = data_get($policy->meta, 'erp_deal_id');
                if ($erpId) {
                    $map[(int) $erpId] = ['policy_id' => $policy->id, 'client_id' => $policy->client_id];
                }
            });

        return $map;
    }

    private function mapPayload(array $record, array &$stats): ?array
    {
        $title = $record['title'] ?? $record['file_name'] ?? $record['disk_name'];
        $diskName = $record['disk_name'];
        if (!$diskName) {
            return null;
        }

        $clientId = $this->resolveClientId($record);

        $sourcePath = $this->resolveSourcePath($diskName);
        $destinationPath = 'documents/' . $diskName;
        $absoluteDestination = storage_path('app/public/' . $destinationPath);

        $fileExists = is_file($sourcePath);
        if ($fileExists) {
            File::ensureDirectoryExists(dirname($absoluteDestination));
            try {
                File::copy($sourcePath, $absoluteDestination);
            } catch (\Throwable $e) {
                $fileExists = false;
            }
        }

        if (!$fileExists) {
            $stats['missing_binary']++;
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
            'erp_id' => $record['id'],
            'title' => $title,
            'file_path' => $destinationPath,
            'source_path' => $sourcePath,
            'file_type' => $record['content_type'] ?? 'application/octet-stream',
            'size' => $record['file_size'] ?? 0,
            'client_id' => $clientId,
            'category' => $this->resolveCategory($record),
            'has_pii' => $this->detectPii($record),
            'is_missing' => !$fileExists,
            'meta' => [
                'field' => $record['field'],
                'attachment_type' => $record['attachment_type'],
                'attachment_id' => $record['attachment_id'],
                'original_name' => $record['file_name'],
            ],
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }

    private function resolveClientId(array $record): ?int
    {
        if ($record['attachment_type'] === 'Ac0\\Erp\\Models\\Client') {
            return $this->clientsByErp[$record['attachment_id']] ?? null;
        }

        if ($record['attachment_type'] === 'Ac0\\Erp\\Models\\Deal') {
            $policy = $this->dealPolicies[$record['attachment_id']] ?? null;
            return $policy['client_id'] ?? null;
        }

        return null;
    }

    private function resolveSourcePath(string $diskName): string
    {
        $segments = [];
        if (strlen($diskName) > 6) {
            $segments[] = substr($diskName, 0, 3);
            $segments[] = substr($diskName, 3, 3);
        }

        $path = $this->uploadsPath;
        if (!empty($segments)) {
            $path .= '/' . implode('/', $segments);
        }

        return $path . '/' . $diskName;
    }

    private function resolveCategory(array $record): string
    {
        return match ($record['field']) {
            'files', 'policy_documents' => 'policies',
            'client_files' => 'contracts',
            default => 'other',
        };
    }

    private function detectPii(array $record): bool
    {
        return $record['attachment_type'] === 'Ac0\\Erp\\Models\\Client';
    }
}
