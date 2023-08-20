<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\Project;
use App\Models\Skill;
use Livewire\Component;
use Livewire\WithPagination;

class Projects extends Component
{
    use Funcs;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $perPage = 50;
    public $orderBy = 'created_at';
    public $order = 'desc';
    public $search = '';

    public $deleteId;

    // settings
    public $delete_dialog;

    protected $listeners = ['project_stored' => '$refresh'];

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => ''],
        'order' => ['except' => ''],
        'orderBy' => ['except' => ''],
    ];


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.projects', ['projects' => Project::where('id', $this->search)->orWhere('name', 'like', '%' . $this->search . '%')->orderBy($this->orderBy, $this->order)->paginate($this->perPage)]);
    }

    function deleteId($id)
    {
        $this->deleteId = $id;
    }

    function delete()
    {
        $project = Project::find($this->deleteId);

        $project->delete();

        $this->success();

        $this->deleteId = null;
    }
}
