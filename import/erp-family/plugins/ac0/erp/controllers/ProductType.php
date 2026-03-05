<?php namespace Ac0\Erp\Controllers;

use Backend;
use BackendMenu;
use Backend\Classes\Controller;

class ProductType extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public $requiredPermissions = [
        'product_types' 
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Ac0.Erp', 'erp', 'erp-product-types');
    }

}
