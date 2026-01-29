<?php

namespace Tests\Fixtures\Http\Livewire;

use Livewire\Component;
use Livewire\Features\SupportValidation\HandlesValidation;

class SimpleLivewireComponent extends Component
{
    use HandlesValidation;

    public string $message;
    public string $another_message = 'from livewire';

    public function mount(string $message)
    {
        $this->message = $message;
    }

    public function render()
    {
        return view('livewire.simple-livewire-component');
    }
}