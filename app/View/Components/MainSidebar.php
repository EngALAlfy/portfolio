<?php

namespace App\View\Components;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SubCategory;
use Illuminate\View\Component;

class MainSidebar extends Component
{

    public $projects_count;
    public $skills_count;
    public $services_count;
    public $pages_count;
    public $contacts_count;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->projects_count = Project::count();
        $this->services_count = Service::count();
        $this->skills_count = Skill::count();
        $this->pages_count = Page::count();
        $this->contacts_count = Contact::count();

    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.main-sidebar');
    }
}
