<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\Project;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateProject extends Component
{
    use Funcs;
    use WithFileUploads;

    public $name;
    public $image;
    public $description;
    public $is_private;
    public $github_url;
    public $demo_url;

    protected $listeners = ['project_stored' => '$refresh'];

    protected $rules = [
        "name" => "required|unique:projects,name|min:2|max:150|string",
        "image" => "required|max:300|image",
        "description" => "required|max:600",
        "is_private" => "required|boolean",
        "github_url" => "required|url|active_url",
        "demo_url" => "required|url|active_url",
    ];

    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function store(){

        $data = $this->validate();

        dd($data , $this->all() , $this->is_private);
        if (isset($data['image'])){
            $data['image'] = upload_image($data['image']);
        }

        $data['slug'] = \Str::slug($data["name"]);

        Project::create($data);

        $this->success();

        $this->emit('project_stored');
        $this->name = null;
        $this->image = null;
        $this->description = null;
        $this->demo_url = null;
        $this->is_private = null;
        $this->github_url = null;
    }


    public function render()
    {
        return view('livewire.create-project');
    }
}
