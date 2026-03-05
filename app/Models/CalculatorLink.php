<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CalculatorLink extends Model
{
    protected $table = 'calculator_links';
    protected $fillable = ['name', 'url', 'company', 'type', 'icon'];
}
