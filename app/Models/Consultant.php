<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Consultant extends Model
{
    protected $fillable = ['erp_id','name','phone','email','photo','status','password'];
    protected $hidden = ['password'];

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
}
