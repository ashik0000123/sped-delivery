<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    // Show all restaurants
    public function index()
    {
        $restaurants = Restaurant::all();
        return view('restaurants.index', compact('restaurants'));
    }

    // Show form to create
    public function create()
    {
        return view('restaurants.create');
    }

    // Store new restaurant
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'address'   => 'nullable|string',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        Restaurant::create($validated);

        return redirect()->route('restaurants.index')->with('success', 'Restaurant added successfully');
    }

    // Show form to edit
    public function edit(Restaurant $restaurant)
    {
        return view('restaurants.edit', compact('restaurant'));
    }

    // Update restaurant
    public function update(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'address'   => 'nullable|string',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $restaurant->update($validated);

        return redirect()->route('restaurants.index')->with('success', 'Restaurant updated successfully');
    }

    // Delete restaurant
    public function destroy(Restaurant $restaurant)
    {
        $restaurant->delete();
        return redirect()->route('restaurants.index')->with('success', 'Restaurant deleted successfully');
    }
}
