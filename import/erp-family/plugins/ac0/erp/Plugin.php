<?php namespace Ac0\Erp;

use Ac0\Erp\Models\Deal;
use Ac0\Erp\Models\DealObserver;
use Ac0\Erp\Models\Payment;
use Ac0\Erp\Models\PaymentObserver;
use System\Classes\PluginBase;
use Backend\Models\User as BackendUserModel;
use Backend\Controllers\Users as BackendUsersController;

/**
 * Plugin class
 */
class Plugin extends PluginBase
{
    /**
     * register method, called when the plugin is first registered.
     */
    public function register()
    {
    }

    /**
     * boot method, called right before the request route.
     */
    public function boot()
    {
        Deal::observe(DealObserver::class);
        Payment::observe(PaymentObserver::class);

        // Add college and teacher field to Users table
        BackendUserModel::extend(function ($model) {
            $model->belongsTo['level_insurance'] = ['Ac0\Erp\Models\Level'];
            $model->belongsTo['level_pension_funds'] = ['Ac0\Erp\Models\Level'];
            $model->belongsTo['level_credits'] = ['Ac0\Erp\Models\Level'];
            $model->belongsTo['level_medical_tourism'] = ['Ac0\Erp\Models\Level'];
            $model->belongsTo['level_investment_products'] = ['Ac0\Erp\Models\Level'];
            $model->belongsTo['parent_insurance'] = ['Backend\Models\User'];
            $model->belongsTo['parent_pension_funds'] = ['Backend\Models\User'];
            $model->belongsTo['parent_credits'] = ['Backend\Models\User'];
            $model->belongsTo['parent_medical_tourism'] = ['Backend\Models\User'];
            $model->belongsTo['parent_investment_products'] = ['Backend\Models\User'];
        });

        // Add college and teacher field to Users form
        BackendUsersController::extendFormFields(function ($form, $model, $context) {
            if (!$model instanceof BackendUserModel)
                return;

            $form->addTabFields([
                'sector_insurance' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.sectors.insurance',
                    'span' => 'full',
                    'type' => 'section'
                ],
                'level_insurance' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.level',
                    'type' => 'recordfinder',
                    'list' => '$/ac0/erp/models/level/columns.yaml',
                    'required' => true,
                    'select' => 'name',
                    'span' => 'auto',
                ],
                'parent_insurance' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.parent',
                    'type' => 'recordfinder',
                    'list' => '$/../modules/backend/models/user/columns.yaml',
                    'required' => true,
                    'select' => 'concat(first_name, " ", last_name)',
                    'nameFrom' => 'fullName',
                    'span' => 'auto',
                ],
                'sector_pension_funds' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.sectors.pension_funds',
                    'span' => 'full',
                    'type' => 'section'
                ],
                'level_pension_funds' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.level',
                    'type' => 'recordfinder',
                    'list' => '$/ac0/erp/models/level/columns.yaml',
                    'required' => true,
                    'select' => 'name',
                    'span' => 'auto',
                ],
                'parent_pension_funds' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.parent',
                    'type' => 'recordfinder',
                    'list' => '$/../modules/backend/models/user/columns.yaml',
                    'required' => true,
                    'select' => 'concat(first_name, " ", last_name)',
                    'nameFrom' => 'fullName',
                    'span' => 'auto',
                ],
                'sector_credits' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.sectors.credits',
                    'span' => 'full',
                    'type' => 'section'
                ],
                'level_credits' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.level',
                    'type' => 'recordfinder',
                    'list' => '$/ac0/erp/models/level/columns.yaml',
                    'required' => true,
                    'select' => 'name',
                    'span' => 'auto',
                ],
                'parent_credits' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.parent',
                    'type' => 'recordfinder',
                    'list' => '$/../modules/backend/models/user/columns.yaml',
                    'required' => true,
                    'select' => 'concat(first_name, " ", last_name)',
                    'nameFrom' => 'fullName',
                    'span' => 'auto',
                ],
                'sector_medical_tourism' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.sectors.medical_tourism',
                    'span' => 'full',
                    'type' => 'section'
                ],
                'level_medical_tourism' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.level',
                    'type' => 'recordfinder',
                    'list' => '$/ac0/erp/models/level/columns.yaml',
                    'required' => true,
                    'select' => 'name',
                    'span' => 'auto',
                ],
                'parent_medical_tourism' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.parent',
                    'type' => 'recordfinder',
                    'list' => '$/../modules/backend/models/user/columns.yaml',
                    'required' => true,
                    'select' => 'concat(first_name, " ", last_name)',
                    'nameFrom' => 'fullName',
                    'span' => 'auto',
                ],
                'sector_investment_products' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.sectors.investment_products',
                    'span' => 'full',
                    'type' => 'section'
                ],
                'level_investment_products' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.level',
                    'type' => 'recordfinder',
                    'list' => '$/ac0/erp/models/level/columns.yaml',
                    'required' => true,
                    'select' => 'name',
                    'span' => 'auto',
                ],
                'parent_investment_products' => [
                    'tab' => 'ac0.erp::lang.levels',
                    'label' => 'ac0.erp::lang.parent',
                    'type' => 'recordfinder',
                    'list' => '$/../modules/backend/models/user/columns.yaml',
                    'required' => true,
                    'select' => 'concat(first_name, " ", last_name)',
                    'nameFrom' => 'fullName',
                    'span' => 'auto',
                ],
            ]);
        });
    }

    /**
     * registerComponents used by the frontend.
     */
    public function registerComponents()
    {
    }

    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }
}
