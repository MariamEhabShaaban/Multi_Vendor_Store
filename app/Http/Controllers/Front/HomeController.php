<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $title = 'Home Page';
        $products =[];
        return view('layouts.front',compact('title','products'));
    }
}
