<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpPayments3 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_payments', function($table)
        {
            $table->smallInteger('due_date')->nullable()->unsigned(false)->default(null)->comment(null)->change();
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_payments', function($table)
        {
            $table->dateTime('due_date')->nullable()->unsigned(false)->default(null)->comment(null)->change();
        });
    }
}
