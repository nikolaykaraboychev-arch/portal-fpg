<?php

namespace App\View\Components;

use App\Services\MenuService;
use Illuminate\View\Component;

class SidebarMenu extends Component
{
    public array $menuItems;

    public function __construct()
    {
        $this->menuItems = MenuService::getMenuItems();
    }

    public function render()
    {
        return view('components.sidebar-menu');
    }
}
