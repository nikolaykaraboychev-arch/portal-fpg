<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpProductTypes extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_product_types', function($table)
        {
            $table->string('section', 50)->nullable();
            $table->index('section');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_product_types', function($table)
        {
            $table->dropColumn('section');
        });
    }
}