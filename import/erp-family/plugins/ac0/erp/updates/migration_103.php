<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class Migration103 extends Migration
{
    public function up()
    {
        Schema::table('backend_users', function ($table) {
            $table->bigInteger('level_id')->unsigned()->nullable();
            $table->integer('parent_id')->unsigned()->nullable();

            $table->foreign('level_id')->references('id')->on('ac0_erp_levels');
            $table->foreign('parent_id')->references('id')->on('backend_users');
            
            $table->index('level_id');
            $table->index('parent_id');
        });
    }

    public function down()
    {
        Schema::table('backend_users', function ($table) {
            $table->dropForeign('backend_users_level_id_foreign');
            $table->dropForeign('backend_users_parent_id_foreign');
            
            $table->dropColumn('level_id');
            $table->dropColumn('parent_id');
        });
    }
}