<?php

namespace App\Livewire\Calculators;

use App\Livewire\BaseComponent;
use App\Models\CalculatorLink;

class CalculatorDirectory extends BaseComponent
{
    protected function getPermission(): string
    {
        return 'calculators.view';
    }

    public function render()
    {
        $calculators = CalculatorLink::orderBy('company')->orderBy('order')->get()->groupBy('company');
        return view('livewire.calculators.calculator-directory', compact('calculators'))->layout('layouts.portal');
    }
}
