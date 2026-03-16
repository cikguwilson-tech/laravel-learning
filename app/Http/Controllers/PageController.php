<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
   public function home()
   {
        $message = 'Welcome to the homepage.';
        return view('pages.home', compact('message'));
   } 
   public function about()
   {
        $message = 'This is about us';
        return view('pages.about', compact('message'));

   } 
   public function contact()
   {
        $message = 'Contact us here';
        return view('pages.contact', compact('message'));

   } 
}
