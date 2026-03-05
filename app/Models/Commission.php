<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    protected $fillable = ['consultant_id','client_id','product','period','premium_income','team_result','passive_income','personal_result','courier','paid','level','report_number'];
    protected $casts = ['period' => 'date','premium_income'=>'decimal:2','team_result'=>'decimal:2','passive_income'=>'decimal:2','personal_result'=>'decimal:2','courier'=>'decimal:2','paid'=>'boolean'];

    public function consultant()
    {
        return $this->belongsTo(Consultant::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
