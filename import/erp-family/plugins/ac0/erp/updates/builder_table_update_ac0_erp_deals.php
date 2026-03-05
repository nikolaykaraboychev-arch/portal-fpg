<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateAc0ErpDeals extends Migration
{
    public function up()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->renameColumn('user_id', 'consultant_id');
        });
    }
    
    public function down()
    {
        Schema::table('ac0_erp_deals', function($table)
        {
            $table->renameColumn('consultant_id', 'user_id');
        });
    }
}
