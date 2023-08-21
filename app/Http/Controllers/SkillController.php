<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Http\Resources\SkillResource;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function index()
    {
        return view("skills.index");
    }


    /**
     * Get data as json for api
     * @return AnonymousResourceCollection
     */
    public function ajax()
    {
        $skills = Skill::latest()->get();
        return SkillResource::collection($skills);
    }

}
