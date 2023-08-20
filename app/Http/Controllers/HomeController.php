<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Info;
use App\Models\Project;
use App\Models\Skill;

class HomeController extends Controller
{

    function index()
    {
        $info_count = Info::count();
        $projects_count = Project::count();
        $skills_count = Skill::count();
        $contacts_count = Contact::count();
        return view('home.index' , compact('skills_count','contacts_count' , 'info_count' , 'skills_count' , 'projects_count'));
    }

    function randomHexColor()
    {
        return '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
    }


}
