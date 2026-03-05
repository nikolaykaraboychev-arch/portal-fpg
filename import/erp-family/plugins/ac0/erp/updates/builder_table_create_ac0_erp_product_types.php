<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateAc0ErpProductTypes extends Migration
{
    public function up()
    {
        Schema::create('ac0_erp_product_types', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('name', 255);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ac0_erp_product_types');
    }
}
