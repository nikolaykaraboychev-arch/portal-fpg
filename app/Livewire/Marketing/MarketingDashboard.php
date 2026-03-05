<?php

namespace App\Livewire\Marketing;

use App\Livewire\BaseComponent;
use App\Models\Client;
use App\Models\MarketingTemplate;
use App\Models\Policy;
use Livewire\Attributes\Url;

class MarketingDashboard extends BaseComponent
{
    protected function getPermission(): string
    {
        return 'marketing.view';
    }

    #[Url]
    public ?int $selectedClient = null;

    #[Url]
    public ?int $selectedTemplate = null;

    public bool $includeLogo = true;
    public bool $includeSignature = true;
    public bool $watermark = false;

    public $clientPolicies;

    public function mount(): void
    {
        $this->loadClientPolicies();
    }

    public function updatedSelectedClient(): void
    {
        $this->loadClientPolicies();
    }

    protected function loadClientPolicies(): void
    {
        if ($this->selectedClient) {
            $this->clientPolicies = Policy::where('client_id', $this->selectedClient)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $this->clientPolicies = collect();
        }
    }

    public function generatePdf(): void
    {
        if (!$this->selectedClient || !$this->selectedTemplate) {
            $this->dispatch('notify', type: 'error', message: 'Моля изберете клиент и шаблон.');
            return;
        }

        // TODO: Implement PDF generation
        $this->dispatch('notify', type: 'info', message: 'PDF генерацията е в процес на разработка.');
    }

    public function render()
    {
        $clients = Client::orderBy('name')->get(['id', 'name']);
        $templates = MarketingTemplate::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('livewire.marketing.marketing-dashboard', compact('clients', 'templates'))->layout('layouts.portal');
    }
}