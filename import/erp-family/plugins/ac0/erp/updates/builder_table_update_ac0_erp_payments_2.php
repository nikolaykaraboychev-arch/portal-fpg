<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpPayments2 extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_payments', function($table)
        {
            $table->dateTime('due_date')->nullable()->change();
            $table->decimal('amount', 10, 2)->nullable()->change();
            $table->decimal('percent_commission', 10, 2)->nullable()->change();
            $table->decimal('commission', 10, 2)->nullable()->change();
            
            $table->foreign('deal_id')->references('id')->on('ac0_erp_deals')->onUpdate('cascade')->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_payments', function($table)
        {
            $table->dropForeign('ac0_erp_payments_deal_id_foreign');
    
            $table->dateTime('due_date')->nullable(false)->change();
            $table->decimal('amount', 10, 2)->nullable(false)->change();
            $table->decimal('percent_commission', 10, 2)->nullable(false)->change();
            $table->decimal('commission', 10, 2)->nullable(false)->change();
        });
    }
}
