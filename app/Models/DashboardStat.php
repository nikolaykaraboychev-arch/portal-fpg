<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DashboardStat extends Model
{
    protected $table = 'dashboard_stats';
    protected $fillable = ['consultant_id', 'period', 'metric', 'value', 'rank'];

    public function consultant() { return $this->belongsTo(Consultant::class); }
}
