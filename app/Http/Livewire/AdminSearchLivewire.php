<?php

namespace App\Http\Livewire;

use App\Models\CV;
use Livewire\Component;

class AdminSearchLivewire extends Component
{

    public $query;

    public $result;

    public function search(){
        $this->result = CV::where("name" , "LIKE" , "%" . $this->query . "%")->get();
    }

    public function render()
    {
        return view('livewire.admin-search-livewire');
    }
}
