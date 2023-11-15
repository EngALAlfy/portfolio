<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\Info;
use App\Models\Skill;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateInfo extends Component
{
    use Funcs;
    use WithFileUploads;


    public $key;
    public $value;
    public $file_mode;

    protected $listeners = ['info_stored' => '$refresh'];

    protected $rules = [
        "key" => "required|unique:infos,key|min:2|max:150|string",
        "value" => "required",
    ];

    public function updated($propertyName){
        if($propertyName == "file_mode") {
            $this->value = null;
        }
        $this->validateOnly($propertyName);
    }


    public function store(){

        if($this->file_mode)
        {
            $this->value = $this->value->store('files');
        }

        $data = $this->validate();

        Info::create($data);

        $this->success();

        $this->emit('info_stored');
        $this->key = null;
        $this->value = null;
    }


    public function render()
    {
        return view('livewire.create-info');
    }
}
