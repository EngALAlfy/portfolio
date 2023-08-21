<?php

namespace App\Http\Controllers;

use App\Http\Resources\InfoResource;
use App\Models\Info;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InfoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        return view("info.index");
    }

    /**
     * Get data as json for api
     * @return AnonymousResourceCollection
     */
    public function ajax()
    {
        $info = Info::latest()->get();
        return InfoResource::collection($info);
    }
}
