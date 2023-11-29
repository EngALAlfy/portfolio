<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return view("services.index");
    }

    public function store(StoreServiceRequest $request)
    {

        $data = $request->validated();

        if (isset($data['image'])) {
            $data['image'] = upload_image($data['image']);
        }

        $data['slug'] = \Str::slug($data["name"]);

        Service::create($data);

        $this->success();

        return redirect()->route('admin.services.index');
    }

    function create()
    {
        return view("services.create");
    }

    function edit(Service $service)
    {
        return view("services.edit", compact("service"));
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {

        $data = $request->validated();

        if (isset($data['image'])) {
            $data['image'] = upload_image($data['image']);
        }

        $data['slug'] = \Str::slug($data["name"]);

        $service->update($data);

        $this->success();

        return redirect()->route('admin.services.index');
    }

    /**
     * Get data as json for api
     * @return AnonymousResourceCollection
     */
    public function ajax()
    {
        $services = Service::latest()->get();
        return ServiceResource::collection($services);
    }


    /**
     * Display the specified resource.
     *
     * @param Service $service
     * @return Application|Factory|View
     */
    public function show(Service $service)
    {
        return view("services.show", compact("service"));
    }

    /**
     * Display the specified resource for api.
     *
     * @param Service $service
     * @return ServiceResource
     */
    public function ajaxShow(Service $service)
    {
        return new ServiceResource($service);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param Service $service
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Service $service)
    {
        $service->delete();
        $this->success("all.done_successfully");
        return redirect()->route('admin.services.index');
    }
}
