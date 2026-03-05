<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LibraryItem extends Model
{
    protected $fillable = ['title', 'type', 'file_path', 'youtube_url', 'category', 'tags'];
    protected $casts = ['tags' => 'array'];
}
