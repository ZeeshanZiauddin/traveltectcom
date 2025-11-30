<?php

namespace App\Livewire;

use Joaopaulolndev\FilamentGeneralSettings\Models\GeneralSetting;
use Livewire\Component;

class Header extends Component
{
    public $phone;
    public $email;
    public $address;
    public $socials = [];

    public function mount(GeneralSetting $settings)
    {
        $this->phone = $settings->phone ?? '+000 000 000';
        $this->email = $settings->email ?? 'info@example.com';
        $this->address = $settings->address ?? '123 Street, City';
        $this->socials = [
            'facebook' => $settings->facebook ?? '#',
            'twitter' => $settings->twitter ?? '#',
            'linkedin' => $settings->linkedin ?? '#',
        ];
    }

    public function render()
    {
        return view('livewire.header');
    }
}