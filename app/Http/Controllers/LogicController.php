<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogicController extends Controller
{
    public function show()
    {
        $isLoggedIn = true;

        $users = [
            ['name' => 'Wilson', 'role' => 'admin'],
            ['name' => 'Cecilia', 'role' => 'editor'],
            ['name' => 'Warrick', 'role' => 'subscriber'],
        ];

        $products = []; // simulate an empty array for @forelse

        $profile = [
            'name' => 'Cecilia',
            'email' => 'cecilia@library.com',
        ];
    
        $status = 'active';

        return view('logic', compact('isLoggedIn', 'users', 'products', 'profile', 'status'));
    }
}
