<?php

namespace App\Livewire;


use Joaopaulolndev\FilamentGeneralSettings\Models\GeneralSetting;
use Livewire\Component;
use App\Settings\GeneralSettings;

class Navbar extends Component
{
    public string $brand;
    public string $phone;
    public ?string $brandMobile = null; // optional override
    public ?string $brandUrl = null;

    public function mount(GeneralSetting $settings)
    {
        // Pull site name / branding from settings (fallback to app.name)
        $settings = $settings->all()->first();
        if (!$settings) {
            $settings = new GeneralSetting();
        }

        $this->phone = str_replace(' ', '', $settings->support_phone ?? '+000000000');
        $this->brand = $settings->site_name ?? config('app.name', 'Airnine Travel');
        $this->brandMobile = $this->brand;
        $this->brandUrl = route('home');
    }

    public function render()
    {
        return view('livewire.navbar');
    }
}