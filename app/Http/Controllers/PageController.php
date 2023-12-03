<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|Response
     */
    public function index()
    {
        //
        return view('pages.index');
    }

    public function plain(Page $page)
    {
        //
        return view('pages.plain', compact('page'));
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

    public function store(StorePageRequest $request)
    {
        $data = $request->validated();

        Page::create($data);

        $this->success();

        return redirect()->route('admin.pages.index');
    }

    public function create()
    {
        return view('pages.create');
    }

    public function edit(Page $page)
    {
        return view('pages.edit', compact('page'));
    }

    public function update(UpdatePageRequest $request, Page $page)
    {
        $data = $request->validated();

        $page->update($data);

        $this->success();

        return redirect()->route('admin.pages.index');
    }

}
