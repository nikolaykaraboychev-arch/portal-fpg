<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FpgEmployee extends Model
{
    protected $table = 'fpg_employees';
    protected $fillable = ['name', 'phone', 'email', 'position', 'department', 'photo', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
