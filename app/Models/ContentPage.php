<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ContentPage extends Model
{
    protected $table = 'content_pages';
    protected $fillable = ['slug', 'title', 'content', 'type', 'is_published'];
    protected $casts = ['is_published' => 'boolean'];
}
