<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpProfits extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_profits', function($table)
        {
            $table->boolean('is_paid')->nullable()->default(0)->change();
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_profits', function($table)
        {
            $table->boolean('is_paid')->nullable(false)->default(null)->change();
        });
    }
}
