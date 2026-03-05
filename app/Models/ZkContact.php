<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ZkContact extends Model
{
    protected $table = 'zk_contacts';
    protected $fillable = ['company', 'name', 'phone', 'email', 'position', 'department', 'notes'];
}
