<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function showForm()
    {
        return view('form.form');
    }

    public function handleForm(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        return redirect()->route('form.result')->with('data', $validated);
    }

    public function showResult()
    {
        $data = session('data');
        return view('form.result', compact('data'));
    }
}
