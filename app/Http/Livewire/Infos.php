<?php

namespace App\Http\Livewire;

use App\Http\Helpers\Funcs;
use App\Models\Info;
use App\Models\Skill;
use Livewire\Component;
use Livewire\WithPagination;

class Infos extends Component
{
    use Funcs;
    use WithPagination;

    public const INFOS = [
        "",
    ];
    public $perPage = 50;
    public $orderBy = 'created_at';
    public $order = 'desc';
    public $search = '';

    public $deleteId;

    // settings
    public $delete_dialog;
    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['info_stored' => '$refresh' , 'info_updated' => '$refresh'];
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
        return view('livewire.infos', [
            'infos' => Info::whereNotIn("key", self::INFOS)->where('key', 'like', '%' . $this->search . '%')->orderBy($this->orderBy, $this->order)->paginate($this->perPage)
        ]);
    }

    function edit($key)
    {
        $this->emit("info_edit" , $key);
    }

    function deleteId($id)
    {
        $this->deleteId = $id;
    }

    function delete()
    {
        $info = Info::find($this->deleteId);

        $info->delete();

        $this->success();

        $this->deleteId = null;
    }
}
