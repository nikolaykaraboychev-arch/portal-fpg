<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpLeads extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_leads', function($table)
        {
            $table->bigIncrements('id')->nullable(false)->unsigned()->default(null)->comment(null)->change();
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_leads', function($table)
        {
            $table->increments('id')->nullable(false)->unsigned()->default(null)->comment(null)->change();
        });
    }
}
