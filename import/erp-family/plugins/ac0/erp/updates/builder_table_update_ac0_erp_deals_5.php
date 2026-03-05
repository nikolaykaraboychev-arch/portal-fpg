<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpDeals5 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->string('insurance_type', 50)->nullable();
            $table->boolean('is_new')->nullable();
            
            $table->index('insurance_type');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->dropColumn('insurance_type');
            $table->dropColumn('is_new');
        });
    }
}
