<?php namespace Ac0\Erp\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class Migration1030 extends Migration
{
    public function up()
    {
        Schema::table('backend_users', function ($table) {
            $table->dropForeign('backend_users_parent_id_foreign');
            $table->dropColumn('parent_id');

            $table->integer('parent_insurance_id')->unsigned()->nullable();
            $table->integer('parent_pension_funds_id')->unsigned()->nullable();
            $table->integer('parent_credits_id')->unsigned()->nullable();
            $table->integer('parent_medical_tourism_id')->unsigned()->nullable();
            $table->integer('parent_investment_products_id')->unsigned()->nullable();

            $table->foreign('parent_insurance_id')->references('id')->on('backend_users');
            $table->foreign('parent_pension_funds_id')->references('id')->on('backend_users');
            $table->foreign('parent_credits_id')->references('id')->on('backend_users');
            $table->foreign('parent_medical_tourism_id')->references('id')->on('backend_users');
            $table->foreign('parent_investment_products_id')->references('id')->on('backend_users');

            $table->index('parent_insurance_id');
            $table->index('parent_pension_funds_id');
            $table->index('parent_credits_id');
            $table->index('parent_medical_tourism_id');
            $table->index('parent_investment_products_id');
        });
    }

    public function down()
    {
        Schema::table('backend_users', function ($table) {
            $table->dropForeign('backend_users_parent_insurance_id_foreign');
            $table->dropForeign('backend_users_parent_pension_funds_id_foreign');
            $table->dropForeign('backend_users_parent_credits_id_foreign');
            $table->dropForeign('backend_users_parent_medical_tourism_id_foreign');
            $table->dropForeign('backend_users_parent_investment_products_id_foreign');

            $table->dropColumn('parent_insurance_id');
            $table->dropColumn('parent_pension_funds_id');
            $table->dropColumn('parent_credits_id');
            $table->dropColumn('parent_medical_tourism_id');
            $table->dropColumn('parent_investment_products_id');

            $table->integer('parent_id')->unsigned()->nullable();
            $table->foreign('parent_id')->references('id')->on('backend_users');
            $table->index('parent_id');
        });
    }
}