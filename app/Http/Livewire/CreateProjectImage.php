<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\ProjectMedia;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateProjectImage extends Component
{
    use Funcs;
    use WithFileUploads;

    public $image;
    public $projectId;

    protected $listeners = ['project_image_stored' => '$refresh'];

    protected $rules = [
        "image" => "required|max:300|image",
    ];

    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }


    public function store(){

        $data = $this->validate();

        $data['project_id'] = $this->projectId;

        if (isset($data['image'])){
            $data['image'] = upload_image($data['image']);
        }

        ProjectMedia::create($data);

        $this->success();

        $this->emit('project_image_stored');
        $this->image = null;
    }


    public function render()
    {
        return view('livewire.create-project-image');
    }
}
