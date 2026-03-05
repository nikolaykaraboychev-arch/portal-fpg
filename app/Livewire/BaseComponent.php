<?php

namespace App\Livewire;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

abstract class BaseComponent extends Component
{
    use AuthorizesRequests;

    abstract protected function getPermission(): string;

    public function boot(): void
    {
        $this->authorize($this->getPermission());
    }

    protected function sanitizeLike(string $input): string
    {
        return addcslashes($input, '%_\\');
    }
}
