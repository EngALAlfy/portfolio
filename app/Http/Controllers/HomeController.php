<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{

    function index()
    {
        return view('home.index');
    }

    function randomHexColor()
    {
        return '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
    }


}
