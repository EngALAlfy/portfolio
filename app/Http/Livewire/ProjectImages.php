<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\ProjectMedia;
use Livewire\Component;

class ProjectImages extends Component
{
    use Funcs;

    public $projectId;
    public $deleteId;
    public $delete_dialog;

    // settings
    protected $listeners = ['project_image_stored' => '$refresh'];

    public function render()
    {
        $images = ProjectMedia::where("project_id", $this->projectId)->latest()->get();
        return view('livewire.project-images', compact("images"));
    }

    function deleteId($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $image = ProjectMedia::find($this->deleteId);
        $image->delete();
        $this->success();
        $this->deleteId = null;
    }
}
