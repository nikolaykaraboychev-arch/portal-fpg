<?php namespace Ac0\Erp\Controllers;

use Backend;
use BackendMenu;
use Backend\Classes\Controller;

class Deals extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\RelationController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $relationConfig = 'config_relation.yaml';

    public $requiredPermissions = [
        'deals'
    ];


    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Ac0.Erp', 'erp', 'erp-deals');
    }

//    function my_callback_function() {
//        echo 'hello world!';
//    }
//
//    public function extendFormFields($this->my_callback_function)

}
