<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateAc0ErpClients extends Migration
{
    public function up()
    {
        Schema::create('ac0_erp_clients', function($table)
        {
            $table->bigIncrements('id')->unsigned();
            $table->string('name', 255)->nullable();
            $table->string('egn', 50)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 255)->nullable();
            $table->bigInteger('lead_id')->nullable()->unsigned();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->fullText('name');
            $table->fullText('egn');
            $table->fullText('phone');
            $table->fullText('email');
            $table->index('lead_id');
            $table->index('created_at');
            $table->index('updated_at');
            $table->index('deleted_at');
            
            $table->foreign('lead_id')->references('id')->on('ac0_erp_leads');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('ac0_erp_clients');
    }
}
