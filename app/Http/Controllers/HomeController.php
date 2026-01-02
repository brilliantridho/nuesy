<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $foods = \App\Models\Food::all();
        $nutrients = \App\Models\Nutrient::all();
        
        return view('home', compact('foods', 'nutrients'));
    }
}
