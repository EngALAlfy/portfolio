<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return view("projects.index");
    }

    public function store(StoreProjectRequest $request)
    {

        $data = $request->validated();

        if (isset($data['image'])) {
            $data['image'] = upload_image($data['image']);
        }

        $data['slug'] = \Str::slug($data["name"]);

        Project::create($data);

        $this->success();

        return redirect()->route('admin.projects.index');
    }

    function create()
    {
        return view("projects.create");
    }

    function edit(Project $project)
    {
        return view("projects.edit", compact("project"));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {

        $data = $request->validated();

        if (isset($data['image'])) {
            $data['image'] = upload_image($data['image']);
        }

        $data['slug'] = \Str::slug($data["name"]);

        $project->update($data);

        $this->success();

        return redirect()->route('admin.projects.index');
    }

    /**
     * Get data as json for api
     * @return AnonymousResourceCollection
     */
    public function ajax()
    {
        $projects = Project::oldest("order")->get();
        return ProjectResource::collection($projects);
    }


    /**
     * Display the specified resource.
     *
     * @param Project $project
     * @return Application|Factory|View
     */
    public function show(Project $project)
    {
        return view("projects.show", compact("project"));
    }

    /**
     * Display the specified resource for api.
     *
     * @param Project $project
     * @return ProjectResource
     */
    public function ajaxShow(Project $project)
    {
        return new ProjectResource($project);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param Project $project
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Project $project)
    {
        $project->delete();
        $this->success("all.done_successfully");
        return redirect()->route('admin.projects.index');
    }
}
