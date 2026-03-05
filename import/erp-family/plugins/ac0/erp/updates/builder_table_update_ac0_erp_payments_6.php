<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpPayments6 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_payments', function($table)
        {
            $table->renameColumn('amount', 'amount_for_commission');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_payments', function($table)
        {
            $table->renameColumn('amount_for_commission', 'amount');
        });
    }
}
