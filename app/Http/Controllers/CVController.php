<?php

namespace App\Http\Controllers;

use App\Models\CV;
use App\Http\Requests\StoreCVRequest;
use App\Http\Requests\UpdateCVRequest;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class CVController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!Auth::user()->checkRole("view_cvs")) {
          Session()->flash('error', __("auth.403"));
            return redirect()->back()->with("error" ,  __("auth.403"));
        }

        $cvs = CV::latest()->get();
        return view('cvs.all', compact('cvs'));
    }


    public function home()
    {
        $cvs = CV::withCount('skills' , 'works' , 'projects')->latest()->get();
        return view('website.home', compact('cvs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->checkRole("create_cvs")) {
            Session()->flash('error', __("auth.403"));
              return redirect()->back()->with("error" ,  __("auth.403"));
          }
        return view('cvs.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCVRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCVRequest $request)
    {

        $data = $request->validated();

        $data["user_id"] = Auth::user()->id;
        $data["slug"] = Str::slug($data["name"]);

        $data["rtl"] = $request->has("rtl");
        $data["have_driving_licence"] = $request->has("have_driving_licence");
        $data["is_marraied"] = $request->has("is_marraied");
        $data["have_car"] = $request->has("have_car");

        $photo = $data["photo"];

        if (isset($photo)) {
            $photoname = Time() . "-" . $photo->getClientOriginalName();
            $dirname = "photos" . "/" . $data["slug"];
            $photo->storePubliclyAs($dirname, $photoname, 'public');
            $data["photo"] = $photoname;
        }

        CV::create($data);

        Session()->flash('success', "تم اضافة السي في بنجاح");

        return redirect()->route('admin.cvs.index')->with("success", "تم اضافة السي في بنجاح");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CV  $cV
     * @return \Illuminate\Http\Response
     */
    public function show(CV $cV)
    {
        //

        $locale = $cV->rtl ?"ar" : "en";
        $rtl = $cV->rtl;
        App::setLocale($locale);

        return view("website.cv" , compact("cV" , "rtl" , "locale"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CV  $cV
     * @return \Illuminate\Http\Response
     */
    public function edit(CV $cV)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCVRequest  $request
     * @param  \App\Models\CV  $cV
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCVRequest $request, CV $cV)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CV  $cV
     * @return \Illuminate\Http\Response
     */
    public function destroy(CV $cV)
    {
        if (Auth::user()->checkRole("delete_cvs")) {
            $cV->delete();
            Session()->flash('success', "تم حذف السي في بنجاح");
        } else {
            Session()->flash('error', __("auth.403"));
        }


        return Redirect::back();
    }
}
