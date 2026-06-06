<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class Appearance extends Component
{
    public $theme = 'light';
    public bool $saved = false;

    public function mount()
    {
        $this->theme = Setting::get('theme', 'light');
    }

    public function saveAppearance()
    {
        $this->validate([
            'theme' => 'required|in:light,dark,system',
        ]);

        Setting::set('theme', $this->theme);

        $this->saved = true;
    }
}
