<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About as AboutModel;

class AboutController extends Controller
{
    //
    public function about(){

        $about = AboutModel::first(); 
        return view('about', compact('about'));
    }
}
