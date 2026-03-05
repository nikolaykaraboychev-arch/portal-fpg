<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PortalLink extends Model
{
    protected $table = 'portal_links';
    protected $fillable = ['name','url','category','icon','order'];
}
