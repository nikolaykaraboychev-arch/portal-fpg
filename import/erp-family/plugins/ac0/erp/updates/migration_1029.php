<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class Migration1029 extends Migration
{
    public function up()
    {
        Schema::table('backend_users', function ($table) {
            $table->dropForeign('backend_users_level_id_foreign');
            $table->dropColumn('level_id');
            
            $table->bigInteger('level_insurance_id')->unsigned()->nullable();
            $table->bigInteger('level_pension_funds_id')->unsigned()->nullable();
            $table->bigInteger('level_credits_id')->unsigned()->nullable();
            $table->bigInteger('level_medical_tourism_id')->unsigned()->nullable();
            $table->bigInteger('level_investment_products_id')->unsigned()->nullable();

            $table->foreign('level_insurance_id')->references('id')->on('ac0_erp_levels');
            $table->foreign('level_pension_funds_id')->references('id')->on('ac0_erp_levels');
            $table->foreign('level_credits_id')->references('id')->on('ac0_erp_levels');
            $table->foreign('level_medical_tourism_id')->references('id')->on('ac0_erp_levels');
            $table->foreign('level_investment_products_id')->references('id')->on('ac0_erp_levels');

            $table->index('level_insurance_id');
            $table->index('level_pension_funds_id');
            $table->index('level_credits_id');
            $table->index('level_medical_tourism_id');
            $table->index('level_investment_products_id');
        });
    }

    public function down()
    {
        Schema::table('backend_users', function ($table) {
            $table->dropForeign('backend_users_level_insurance_id_foreign');
            $table->dropForeign('backend_users_level_pension_funds_id_foreign');
            $table->dropForeign('backend_users_level_credits_id_foreign');
            $table->dropForeign('backend_users_level_medical_tourism_id_foreign');
            $table->dropForeign('backend_users_level_investment_products_id_foreign');
            
            $table->dropColumn('level_insurance_id');
            $table->dropColumn('level_pension_funds_id');
            $table->dropColumn('level_credits_id');
            $table->dropColumn('level_medical_tourism_id');
            $table->dropColumn('level_investment_products_id');
            
            $table->bigInteger('level_id')->unsigned()->nullable();
            $table->foreign('level_id')->references('id')->on('ac0_erp_levels');
            $table->index('level_id');
        });
    }
}