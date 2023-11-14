<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Settings extends Component
{
    use Funcs;

    public $fixed_navbar;
    public $dark_mode;
    public $delete_dialog;
    public $daily_backup;
    public $collaps_sidebar;
    public $font;
    public $theme;
    public $site_name;
    public $site_icon;
    public $color;

    public function mount()
    {
        $this->delete_dialog = filter_var(Setting::find('delete_dialog')->value ?? 0, FILTER_VALIDATE_BOOLEAN);
        $this->dark_mode = filter_var(Setting::find('dark_mode')->value ?? 0, FILTER_VALIDATE_BOOLEAN);
        $this->fixed_navbar = filter_var(Setting::find('fixed_navbar')->value ?? 0, FILTER_VALIDATE_BOOLEAN);
        $this->collaps_sidebar = filter_var(Setting::find('collaps_sidebar')->value ?? 0, FILTER_VALIDATE_BOOLEAN);
        $this->font = Setting::find('font')->value ?? 'font-5';
        $this->theme = Setting::find('theme')->value ?? 'default';
        $this->site_name = Setting::find('site_name')->value ?? 'Portfolio';
        $this->site_icon = Setting::find('site_icon')->value ?? 'default';
        $this->color = Setting::find('color')->value ?? '#27AE60';
   }

    public function updated($name, $value)
    {
        $setting = Setting::find($name);
        if ($setting) {
            $setting->update(['value' => $value, 'user_id' => Auth::user()->id]);
        } else {
            $setting = Setting::create(['key' => $name,'value' => $value, 'user_id' => Auth::user()->id]);
        }
        $this->success(__("all.done_successfully_reload_to_see"));
    }

    public function render()
    {
        return view('livewire.settings');
    }
}
