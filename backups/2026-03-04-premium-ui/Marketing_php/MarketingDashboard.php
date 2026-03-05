<?php

namespace App\Livewire\Marketing;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\MarketingTemplate;
use App\Models\Policy;
use Illuminate\Support\Facades\RateLimiter;

class MarketingDashboard extends BaseComponent
{
    public $selectedClient = '';
    public $selectedTemplate = '';
    public $includeLogo = true;
    public $includeSignature = true;
    public $watermark = false;

    protected function getPermission(): string
    {
        return 'marketing.view';
    }

    public function render()
    {
        $clients = Client::limit(100)->get();
        $templates = MarketingTemplate::all();
        
        $clientPolicies = collect();
        if ($this->selectedClient) {
            $query = Policy::where('client_id', $this->selectedClient);
            
            // Consultants only see their own client policies
            if (auth()->user()->hasRole('consultant')) {
                $query->whereHas('client', fn($q) => $q->where('consultant_id', auth()->id()));
            }
            
            $clientPolicies = $query->get();
        }
        
        return view('livewire.marketing.marketing-dashboard', compact('clients', 'templates', 'clientPolicies'))->layout('layouts.portal');
    }

    public function generatePdf()
    {
        $this->authorize('marketing.pdf.generate');
        
        $key = 'marketing-pdf.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $this->dispatch('notify', ['message' => 'Too many PDF generation attempts.', 'type' => 'error']);
            return;
        }
        RateLimiter::hit($key, 60);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'generate_pdf',
            'entity_type' => 'Marketing',
            'metadata' => [
                'template' => $this->selectedTemplate,
                'client' => $this->selectedClient,
                'include_logo' => $this->includeLogo,
                'include_signature' => $this->includeSignature,
                'watermark' => $this->watermark,
            ],
            'ip_address' => request()->ip(),
            'url' => request()->url(),
        ]);

        $this->dispatch('notify', ['message' => 'PDF генериран успешно!', 'type' => 'success']);
    }
}
