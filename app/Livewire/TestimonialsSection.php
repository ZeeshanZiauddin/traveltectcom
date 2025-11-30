<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Testimonial;

class TestimonialsSection extends Component
{
    public function render()
    {
        return view('livewire.testimonials-section', [
            'testimonials' => Testimonial::latest()->get(),
        ]);
    }
}