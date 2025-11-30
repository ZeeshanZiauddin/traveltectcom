<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Service;

class ServicesList extends Component
{
    public $services;

    public function mount()
    {
        // Fetch all active services ordered by latest
        $this->services = Service::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.services-list');
    }
}