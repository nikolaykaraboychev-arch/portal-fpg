<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpProductTypes2 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_product_types', function($table)
        {
            $table->renameColumn('section', 'sector');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_product_types', function($table)
        {
            $table->renameColumn('sector', 'section');
        });
    }
}
