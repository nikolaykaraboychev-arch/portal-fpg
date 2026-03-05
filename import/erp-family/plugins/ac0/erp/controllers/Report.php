<?php namespace Ac0\Erp\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

class Report extends Controller
{
//    public $implement = [
//        \Backend\Behaviors\FormController::class,
//    ];
//
//    public $formConfig = 'config_form.yaml';

    public $requiredPermissions = [
        'reports'
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Ac0.Erp', 'erp', 'erp-reports');
    }

    public function index()
    {
    }

    public function onReportRender()
    {
//        if (Request::input('someVar') != 'someValue') {
//            throw new ApplicationException('Invalid value');
//        }
//
//        $this->vars['foo'] = 'bar';

        return [
            'reports' => $this->makePartial('reports')
        ];
    }

}
