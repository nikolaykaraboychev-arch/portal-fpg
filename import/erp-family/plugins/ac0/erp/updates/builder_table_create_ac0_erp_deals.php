<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateAc0ErpDeals extends Migration
{
    public function up()
    {
        Schema::create('ac0_erp_deals', function($table)
        {
            $table->bigIncrements('id')->unsigned();
            $table->bigInteger('product_id')->unsigned();
            $table->string('document_number', 255)->nullable();
            $table->string('reg_number', 255)->nullable();
            $table->dateTime('from')->nullable();
            $table->dateTime('to')->nullable();
            $table->boolean('is_entered_in_sirma');
            $table->decimal('prize', 10, 2)->nullable();
            $table->bigInteger('client_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->integer('payments')->unsigned();
            $table->boolean('is_paid');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            
            $table->foreign('product_id')->references('id')->on('ac0_erp_products');
            $table->foreign('client_id')->references('id')->on('ac0_erp_clients');
            $table->foreign('user_id')->references('id')->on('backend_users');
            
            $table->index('created_at');
            $table->index('updated_at');
            $table->index('deleted_at');
            
            $table->index('product_id');
            $table->index('client_id');
            $table->index('user_id');
            
            $table->fullText('document_number');
            $table->fullText('reg_number');
            $table->index('from');
            $table->index('to');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ac0_erp_deals');
    }
}
