<?php

namespace App\Http\Controllers;

use App\Http\Resources\PageResource;
use App\Models\Page;
use App\Http\Requests\StorePageRequest;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('pages.index');
    }

    /**
     * Get data as json for api
     * @return AnonymousResourceCollection
     */
    public function ajax()
    {
        $pages = Page::latest()->select("id" , "slug" ,"title" ,"created_at")->get();
        return PageResource::collection($pages);
    }
    public function show(Page $page)
    {
        //
        return view('pages.show', compact('page'));
    }

    public function create()
    {
        return view('pages.create');
    }

    public function store(StorePageRequest $request)
    {
        $data = $request->validated();

        Page::create($data);

        $this->success();

        return redirect()->route('admin.pages.index');
    }

}
