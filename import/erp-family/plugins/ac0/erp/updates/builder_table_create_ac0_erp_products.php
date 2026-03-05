<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateAc0ErpProducts extends Migration
{
    public function up()
    {
        Schema::create('ac0_erp_products', function($table)
        {
            $table->bigIncrements('id')->unsigned();
            $table->string('name', 255);
            $table->integer('product_type_id')->nullable()->unsigned();
            $table->integer('company_id')->nullable()->unsigned();
            $table->decimal('profit_percantage', 10, 2);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            
            $table->fullText('name');
            $table->index('created_at');
            $table->index('updated_at');
            $table->index('deleted_at');
            $table->index('product_type_id');
            $table->index('company_id');
            
            $table->foreign('product_type_id')->references('id')->on('ac0_erp_product_types');
            $table->foreign('company_id')->references('id')->on('ac0_erp_companies');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ac0_erp_products');
    }
}
