<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Info;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use CyrildeWit\EloquentViewable\Support\Period;

class HomeController extends Controller
{

    public function index()
    {
        $info_count = Info::count();
        $projects_count = Project::count();
        $skills_count = Skill::count();
        $contacts_count = Contact::count();
        $services_count = Service::count();

        $last_info = Info::query()->oldest()->first();

        $all_views_count = views($last_info)->unique()->count();
        $today_views_count = views($last_info)->period(Period::pastDays(1))->unique()->count();
        $last_week_views_count = views($last_info)->period(Period::pastWeeks(1))->unique()->count();

        return view('home.index' , compact(
            'skills_count',
            'services_count',
            'contacts_count',
            'info_count' ,
            'skills_count',
            'all_views_count',
            'today_views_count',
            'last_week_views_count',
            'projects_count'));
    }

    public function front(){
        $last_info = Info::query()->oldest()->first();
        views($last_info)->record();

        $theme = optional(Setting::find("theme"))->value ?? "t1";
        return redirect("/ts/$theme");
    }

}
