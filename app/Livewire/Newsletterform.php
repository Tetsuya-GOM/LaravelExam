<?php

namespace App\Livewire;

use Livewire\Component;

class NewsletterForm extends Component
{
    // Input fields ug success message
    public $name;
    public $email;
    public $successMessage;

    // Validation rules
    protected $rules = [
        // Name: required, at least 3 characters
        'name'  => 'required|min:3',

        // Email: required, valid format, must end with gmail or yahoo
        'email' => [
            'required',
            'email',
            'regex:/^[A-Za-z0-9._%+-]+@(gmail|yahoo)\.com$/i'
        ],
    ];

    // Real-time validation (while typing)
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    // Action kung i-submit ang form
    public function subscribe()
    {
        // Validate tanan inputs
        $this->validate();

        // Simulate nga na-save sa database (pero wala ta DB ani)
        $this->reset(['name', 'email']); // clear fields
        $this->successMessage = "You have successfully subscribed!"; // show success message

        // Dispatch event para mawala after 5 seconds
        $this->dispatch('subscription-success');
    }

    // Render function = return view file
    public function render()
    {
        return view('livewire.newsletterform');
    }
}