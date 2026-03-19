<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $alertMessage = 'welcome to the homepage';
        return view('home', compact('alertMessage'));
    }
    public function about()
    {
        $alertMessage = 'this is the about page';
        return view('about', compact('alertMessage'));
    }
}
