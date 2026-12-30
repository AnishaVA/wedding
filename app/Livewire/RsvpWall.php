<?php

namespace App\Livewire;

use App\Models\Blessing;
use Livewire\Component;

class RsvpWall extends Component
{
    public string $name = '';
    public string $attendance = 'Attending';
    public int $guests = 2;
    public string $message = '';
    public bool $submitted = false;

    protected $rules = [
        'name' => 'required|string|max:100',
        'attendance' => 'required|in:Attending,Sending Blessings',
        'guests' => 'required|integer|min:1|max:15',
        'message' => 'required|string|max:500',
    ];

    public function save()
    {
        $this->validate();

        Blessing::create([
            'name' => $this->name,
            'attendance' => $this->attendance,
            'guests' => $this->attendance === 'Attending' ? $this->guests : 0,
            'message' => $this->message,
        ]);

        $this->reset(['name', 'message']);
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.rsvp-wall', [
            'blessings' => Blessing::latest()->take(20)->get(),
        ]);
    }
}
