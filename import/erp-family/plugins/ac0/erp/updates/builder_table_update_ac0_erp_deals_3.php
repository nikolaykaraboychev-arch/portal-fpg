<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpDeals3 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->decimal('full_prize', 10, 2)->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->dropColumn('full_prize');
        });
    }
}
