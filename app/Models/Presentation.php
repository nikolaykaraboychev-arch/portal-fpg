<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Presentation extends Model
{
    protected $fillable = ['title', 'type', 'content', 'file_path', 'youtube_url', 'category'];
    protected $casts = ['type' => 'string']; // dzo_fl, health, life
}
