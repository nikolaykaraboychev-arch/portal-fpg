<?php

namespace App\Livewire\Content;

use App\Livewire\BaseComponent;
use App\Models\ContentPage;

class PageViewer extends BaseComponent
{
    public $slug = '';

    protected function getPermission(): string
    {
        return 'content.view';
    }

    public function mount($slug)
    {
        $this->slug = $slug;
    }

    public function render()
    {
        $page = ContentPage::where('slug', $this->slug)->where('is_published', true)->firstOrFail();
        return view('livewire.content.page-viewer', compact('page'))->layout('layouts.portal');
    }
}
