<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpProducts2 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_products', function($table)
        {
            $table->renameColumn('profit_percentage', 'percent_commission');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_products', function($table)
        {
            $table->renameColumn('percent_commission', 'profit_percentage');
        });
    }
}
