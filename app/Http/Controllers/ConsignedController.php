<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConsignedController extends Controller
{

    public function create() 
    {
        return view('consigneds.create');
    }

    public function store(Request $request)
    {
        
    }
}
