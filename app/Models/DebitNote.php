<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DebitNote extends Model
{
    protected $fillable = [
        'client_id', 'consultant_id', 'amount', 'description',
        'period_from', 'period_to', 'note_number', 'status', 'sent_at'
    ];
    protected $casts = [
        'period_from' => 'date',
        'period_to' => 'date',
        'sent_at' => 'datetime'
    ];

    public function client() { return $this->belongsTo(Client::class); }
    public function consultant() { return $this->belongsTo(Consultant::class); }
}
