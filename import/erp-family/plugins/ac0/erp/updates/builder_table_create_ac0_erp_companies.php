<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateAc0ErpCompanies extends Migration
{
    public function up()
    {
        Schema::create('ac0_erp_companies', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('name', 255);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->fullText('name');
            $table->index('created_at');
            $table->index('updated_at');
            $table->index('deleted_at');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ac0_erp_companies');
    }
}
