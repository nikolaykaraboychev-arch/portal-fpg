<?php namespace Ac0\Erp\Controllers;

use Backend\Facades\BackendAuth;
use BackendMenu;
use Backend\Classes\Controller;

class Dashboard extends Controller
{
    public $requiredPermissions = [
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Ac0.Erp', 'erp', 'erp-dashboard');
    }

    public function index()
    {
        $this->vars['current_user'] = BackendAuth::getUser();
    }

}
