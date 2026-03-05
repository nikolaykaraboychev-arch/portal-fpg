<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PayAccount extends Model
{
    protected $table = 'pay_accounts';
    protected $fillable = ['client_id', 'consultant_id', 'amount', 'description', 'status', 'paid_at', 'payment_method'];
    protected $casts = ['paid_at' => 'datetime'];

    public function client() { return $this->belongsTo(Client::class); }
    public function consultant() { return $this->belongsTo(Consultant::class); }
}
