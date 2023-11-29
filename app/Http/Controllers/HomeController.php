<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Info;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;

class HomeController extends Controller
{

    public function index()
    {
        $info_count = Info::count();
        $projects_count = Project::count();
        $skills_count = Skill::count();
        $contacts_count = Contact::count();
        $services_count = Service::count();

        $all_views_count = Info::query()->oldest()->first();
        $today_views_count = Info::query()->oldest()->first();
        $last_week_views_count = Info::query()->oldest()->first();

        return view('home.index' , compact('skills_count', 'services_count','contacts_count' , 'info_count' , 'skills_count' , 'projects_count'));
    }

    public function front(){
        $theme = optional(Setting::find("theme"))->value ?? "t1";
        return redirect("/ts/$theme");
    }

}
