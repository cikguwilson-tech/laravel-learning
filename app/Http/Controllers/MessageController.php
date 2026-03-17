<?php

namespace App\Http\Controllers;

use App\services\MessageServiceInterface;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    protected MessageServiceInterface $service;

    // constructor injection
    public function __construct(MessageServiceInterface $service)
    {
        $this->service = $service;
    }
   
    // method injection
    public function show(Request $request)
    {
        $standard = app('standard.message');
        $singleton = app('singleton.message');

        $first = app('singleton.message')->getMessage();
        $second = app('singleton.message')->getMessage();

        return view('message', [
            'interfaceMsg' => $this->service->getMessage(),
            'standardMsg' => $standard->getMessage(),
            'singletonMsg' => $singleton->getMessage(),
            'first' => $first,
            'second' => $second,
        ]);
    }

}
