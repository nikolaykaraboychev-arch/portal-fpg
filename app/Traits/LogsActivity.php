<?php

namespace App\Traits;

use App\Models\AuditLog;

trait LogsActivity
{
    /**
     * Fields that should never be logged (sensitive data)
     */
    protected array $sensitiveFields = [
        'password',
        'remember_token',
        'api_token',
        'secret',
        'certificate_password',
    ];

    /**
     * Log an activity to the audit log
     */
    protected function logActivity(string $action, $entity, array $extra = []): void
    {
        // Skip if no authenticated user and running in console (no request context)
        if (!auth()->check() && app()->runningInConsole()) {
            return;
        }

        // Validate entity has required properties
        if (!is_object($entity) || !isset($entity->id)) {
            return;
        }

        // Get entity type (class name without namespace)
        $entityType = class_basename($entity);

        // Get old values for update/delete actions
        $oldValues = null;
        if ($action !== 'create' && method_exists($entity, 'getOriginal')) {
            $oldValues = $this->sanitizeAttributes($entity->getOriginal());
        }

        // Get new values for create/update actions
        $newValues = null;
        if ($action !== 'delete' && method_exists($entity, 'fresh')) {
            $fresh = $entity->fresh();
            $newValues = $fresh ? $this->sanitizeAttributes($fresh->toArray()) : null;
        }

        // Build metadata
        $metadata = array_merge([
            'user_agent' => request()->userAgent(),
            'method' => request()->method(),
        ], $extra);

        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entity->id,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => request()->ip(),
                'user_agent' => $metadata['user_agent'],
                'url' => request()->url(),
                'method' => $metadata['method'],
            ]);
        } catch (\Exception $e) {
            // Log to Laravel log if audit log fails (don't break the app)
            \Illuminate\Support\Facades\Log::error('Failed to create audit log: ' . $e->getMessage());
        }
    }

    /**
     * Sanitize sensitive fields from attributes
     */
    protected function sanitizeAttributes(?array $attributes): ?array
    {
        if ($attributes === null) {
            return null;
        }

        return array_diff_key($attributes, array_flip($this->sensitiveFields));
    }
}