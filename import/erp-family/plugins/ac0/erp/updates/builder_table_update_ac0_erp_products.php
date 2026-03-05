<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpProducts extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_products', function($table)
        {
            $table->renameColumn('profit_percantage', 'profit_percentage');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_products', function($table)
        {
            $table->renameColumn('profit_percentage', 'profit_percantage');
        });
    }
}
