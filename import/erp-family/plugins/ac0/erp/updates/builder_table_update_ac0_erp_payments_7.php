<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpPayments7 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_payments', function($table)
        {
            $table->boolean('is_paid');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_payments', function($table)
        {
            $table->dropColumn('is_paid');
        });
    }
}
