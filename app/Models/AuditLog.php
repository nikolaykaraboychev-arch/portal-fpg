<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'action', 'entity_type', 'entity_id',
        'old_values', 'new_values', 'ip_address', 'user_agent', 'url', 'method'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'entity_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByEntity($query, string $type, ?int $id = null)
    {
        $query->where('entity_type', $type);
        if ($id) {
            $query->where('entity_id', $id);
        }
        return $query;
    }

    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function getEntityNameAttribute(): string
    {
        $class = class_basename($this->entity_type);
        return $class;
    }

    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'create' => 'Създаване',
            'update' => 'Обновяване',
            'delete' => 'Изтриване',
            'login' => 'Вход',
            'logout' => 'Изход',
            'view' => 'Преглед',
            'approve' => 'Одобряване',
            'reject' => 'Отхвърляне',
            default => $this->action,
        };
    }

    public function getActionColorAttribute(): string
    {
        return match($this->action) {
            'create' => 'green',
            'update' => 'blue',
            'delete' => 'red',
            'login' => 'purple',
            'logout' => 'gray',
            'view' => 'yellow',
            'approve' => 'green',
            'reject' => 'red',
            default => 'gray',
        };
    }
}
