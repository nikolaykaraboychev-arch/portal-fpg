<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateAc0ErpPayments extends Migration
{
    public function up()
    {
        Schema::create('ac0_erp_payments', function($table)
        {
            $table->bigIncrements('id')->unsigned();
            $table->dateTime('due_date');
            $table->decimal('amount', 10, 2);
            $table->bigInteger('client_id')->unsigned();
            $table->integer('consultant_id')->unsigned();
            $table->decimal('percent_commission', 10, 2);
            $table->decimal('commission', 10, 2);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            
            $table->index('created_at');
            $table->index('updated_at');
            $table->index('deleted_at');
            $table->index('due_date');
            $table->index('client_id');
            $table->index('consultant_id');
            
            $table->foreign('client_id')->references('id')->on('ac0_erp_clients');
            $table->foreign('consultant_id')->references('id')->on('backend_users');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ac0_erp_payments');
    }
}
