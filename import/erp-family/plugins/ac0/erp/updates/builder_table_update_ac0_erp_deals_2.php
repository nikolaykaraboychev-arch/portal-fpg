<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpDeals2 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->renameColumn('payments', 'payments_count');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->renameColumn('payments_count', 'payments');
        });
    }
}
