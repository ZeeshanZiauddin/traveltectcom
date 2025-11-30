<?php

namespace App\Livewire;

use Joaopaulolndev\FilamentGeneralSettings\Models\GeneralSetting;
use Livewire\Component;
use App\Settings\GeneralSettings;

class Topbar extends Component
{
    public string $address;
    public string $email;
    public string $phone;
    public array $socials = [];

    public function mount(GeneralSetting $settings)
    {

        $all_settings = $settings->all()->first();
        $this->address = $all_settings->address ?? '';
        $this->email = $all_settings->support_email ?? '';
        $this->phone = $all_settings->support_phone ?? '';
        $this->socials = [
            'facebook' => $all_settings->social_network['facebook'] ?? '#',
            'instagram' => $all_settings->social_network['instagram'] ?? '#',
            'linkedin' => $all_setting->social_network['instagram'] ?? '#',
        ];
    }

    public function render()
    {
        return view('livewire.topbar');
    }
}