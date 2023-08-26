<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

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
     * @return JsonResponse
     */
    public function ajax()
    {
        $info = Info::latest()->pluck("value"   , "key");
        return response()->json($info);
    }
}
