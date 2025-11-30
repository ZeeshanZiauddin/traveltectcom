<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NewsletterSubscription;

class NewsletterForm extends Component
{
    public string $email = '';

    protected function rules()
    {
        return [
            'email' => 'required|email:rfc,dns|unique:newsletter_subscriptions,email',
        ];
    }

    public function subscribe()
    {
        $this->validate();

        NewsletterSubscription::create([
            'email' => $this->email,
        ]);

        $this->reset('email');

        session()->flash('success', 'You have been subscribed successfully!');
    }

    public function render()
    {
        return view('livewire.newsletter-form');
    }
}