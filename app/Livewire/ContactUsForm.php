<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ContactUs;

class ContactUsForm extends Component
{
    public $name;
    public $email;
    public $mobile;
    public $subject;
    public $message;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'mobile' => 'nullable|string|max:20',
        'subject' => 'nullable|string|max:255',
        'message' => 'required|string|max:2000',
    ];

    public function submit()
    {
        $this->validate();

        ContactUs::create([
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'subject' => $this->subject,
            'message' => $this->message,
        ]);

        session()->flash('success', 'Your message has been submitted successfully!');

        $this->reset(); // reset form fields
    }

    public function render()
    {
        return view('livewire.contact-us-form');
    }
}