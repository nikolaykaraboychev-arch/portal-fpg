<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateAc0ErpProfits extends Migration
{
    public function up()
    {
        Schema::create('ac0_erp_profits', function($table)
        {
            $table->bigIncrements('id')->unsigned();
            $table->integer('consultant_id')->unsigned();
            $table->bigInteger('payment_id')->unsigned();
            $table->decimal('percent_commission', 10, 2);
            $table->decimal('amount', 10, 2);
            $table->boolean('is_paid');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            
            $table->foreign('consultant_id')->references('id')->on('backend_users');
            $table->foreign('payment_id')->references('id')->on('ac0_erp_payments')->onUpdate('cascade')->onDelete('cascade');
    
            $table->index('consultant_id');
            $table->index('payment_id');
            $table->index('created_at');
            $table->index('updated_at');
            $table->index('deleted_at');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ac0_erp_profits');
    }
}
