<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FoodController extends Controller
{
    /**
     * Display a listing of the foods.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $foods = \App\Models\Food::with('nutrients')->latest()->get();
        return view('foods.index', compact('foods'));
    }

    /**
     * Show the form for creating a new food.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $nutrients = \App\Models\Nutrient::all();
        return view('foods.create', compact('nutrients'));
    }

    /**
     * Store a newly created food in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nutrients' => 'array',
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time().'.'.$image->getClientOriginalExtension();
            $destinationPath = public_path('/images/foods');
            $image->move($destinationPath, $name);
            $input['image_path'] = 'images/foods/'.$name;
        }

        $food = \App\Models\Food::create($input);

        if ($request->has('nutrients')) {
            $food->nutrients()->attach($request->nutrients);
        }

        return redirect()->route('foods.index')
                        ->with('success', 'Food created successfully.');
    }

    /**
     * Display the specified food.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $food = \App\Models\Food::with('nutrients')->findOrFail($id);
        return view('foods.show', compact('food'));
    }

    /**
     * Filter foods by nutrient.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function filterByNutrient(Request $request)
    {
        $nutrientId = $request->input('nutrient_id');
        
        $foods = \App\Models\Food::whereHas('nutrients', function($query) use ($nutrientId) {
            $query->where('nutrients.id', $nutrientId);
        })->with('nutrients')->get();
        
        $nutrient = \App\Models\Nutrient::findOrFail($nutrientId);
        
        return view('foods.filtered', compact('foods', 'nutrient'));
    }
}
