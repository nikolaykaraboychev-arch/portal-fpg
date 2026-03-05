<?php

namespace App\Livewire\Links;

use App\Livewire\BaseComponent;
use App\Models\PortalLink;

class LinkDirectory extends BaseComponent
{
    protected function getPermission(): string
    {
        return 'links.view';
    }

    public function render()
    {
        $links = PortalLink::orderBy('category')->orderBy('order')->get()->groupBy('category');
        return view('livewire.links.link-directory', compact('links'))->layout('layouts.portal');
    }
}
