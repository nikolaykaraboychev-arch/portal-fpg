<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'erp_id',
        'title',
        'file_path',
        'source_path',
        'file_type',
        'size',
        'client_id',
        'category',
        'has_pii',
        'is_missing',
        'meta',
    ];

    protected $casts = [
        'has_pii' => 'boolean',
        'is_missing' => 'boolean',
        'meta' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
