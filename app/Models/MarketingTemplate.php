<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MarketingTemplate extends Model
{
    protected $fillable = ['name','content','type','include_logo','include_signature','watermark'];
    protected $casts = ['include_logo' => 'boolean', 'include_signature' => 'boolean', 'watermark' => 'boolean'];
}
