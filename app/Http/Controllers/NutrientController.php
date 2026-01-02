<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NutrientController extends Controller
{
    /**
     * Display a listing of the nutrients.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $nutrients = \App\Models\Nutrient::with('foods')->get();
        return view('nutrients.index', compact('nutrients'));
    }

    /**
     * Display the specified nutrient.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $nutrient = \App\Models\Nutrient::with('foods')->findOrFail($id);
        return view('nutrients.show', compact('nutrient'));
    }
}
