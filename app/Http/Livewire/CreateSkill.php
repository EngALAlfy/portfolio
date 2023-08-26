<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\Skill;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateSkill extends Component
{
    use Funcs;
    use WithFileUploads;


    public $name;
    public $image;
    public $percent;

    protected $listeners = ['skill_stored' => '$refresh'];

    protected $rules = [
        "name" => "required|unique:skills,name|min:2|max:150|string",
        "image" => "nullable|max:300|image",
        "percent" => "required|max:100|min:0",
    ];

    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }


    public function store(){

        $data = $this->validate();

        if (isset($data['image'])){
            $data['image'] = upload_image($data['image']);
        }

        Skill::create($data);

        $this->success();

        $this->emit('skill_stored');
        $this->name = null;
        $this->image = null;
        $this->percent = null;
    }


    public function render()
    {
        return view('livewire.create-skill');
    }
}
