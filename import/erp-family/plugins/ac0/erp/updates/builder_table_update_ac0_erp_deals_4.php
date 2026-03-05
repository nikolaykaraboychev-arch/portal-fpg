<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpDeals4 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->dropColumn('is_paid');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->boolean('is_paid');
        });
    }
}
