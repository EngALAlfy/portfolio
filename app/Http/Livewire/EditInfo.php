<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\Info;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditInfo extends Component
{
    use Funcs;
    use WithFileUploads;

    public $key;
    public $value;

    protected $listeners = ['info_updated' => '$refresh' , 'info_edit'];

    protected $rules = [
        "value" => "required",
    ];

    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }


    public function store(){

        $data = $this->validate();

        Info::where("key" ,$this->key)->update($data);

        $this->success();

        $this->emit('info_updated');
        $this->value = null;
    }


    public function render()
    {
        return view('livewire.edit-info');
    }

    public function info_edit(Info $info){
        $this->key = $info->key;
        $this->value = $info->value;
    }
}
