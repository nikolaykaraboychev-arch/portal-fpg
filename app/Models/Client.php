<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['erp_id','name','egn','phone','email','birth_date','address','status','consultant_id','created_at','updated_at'];
    protected $casts = ['birth_date' => 'date'];

    public function consultant()
    {
        return $this->belongsTo(Consultant::class);
    }

    public function policies()
    {
        return $this->hasMany(Policy::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
}
