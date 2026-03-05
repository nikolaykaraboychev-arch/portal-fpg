<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = ['client_id','consultant_id','product','type','amount','status','notes'];
    protected $casts = ['amount' => 'decimal:2'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function consultant()
    {
        return $this->belongsTo(Consultant::class);
    }
}
