<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\Skill;
use Livewire\Component;
use Livewire\WithPagination;

class Skills extends Component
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

    protected $listeners = ['skill_stored' => '$refresh'];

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
        return view('livewire.skills', ['skills' => Skill::where('id', $this->search)->orWhere('name', 'like', '%' . $this->search . '%')->orderBy($this->orderBy, $this->order)->paginate($this->perPage)]);
    }

    function deleteId($id)
    {
        $this->deleteId = $id;
    }

    function delete()
    {
        $skill = Skill::find($this->deleteId);

        $skill->delete();

        $this->success();

        $this->deleteId = null;
    }
}
