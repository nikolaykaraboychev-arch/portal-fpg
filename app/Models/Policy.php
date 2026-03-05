<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = [
        'client_id',
        'consultant_id',
        'company',
        'product',
        'policy_number',
        'start_date',
        'end_date',
        'installment',
        'payments_count',
        'amount',
        'amount_total',
        'status',
        'type',
        'notes',
        'meta',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'installment' => 'decimal:2',
        'amount' => 'decimal:2',
        'amount_total' => 'decimal:2',
        'meta' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function consultant()
    {
        return $this->belongsTo(Consultant::class);
    }
}
