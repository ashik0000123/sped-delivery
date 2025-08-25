<?php

namespace App\Http\Controllers;

use App\Models\DeliveryMan;
use Illuminate\Http\Request;

class DeliveryManController extends Controller
{
    public function index()
    {
        $deliveryMen = DeliveryMan::all();
        return view('delivery_men.index', compact('deliveryMen'));
    }

    public function create()
    {
        return view('delivery_men.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'required|string|unique:delivery_men,phone',
            'status'     => 'required|in:available,busy,offline',
            'latitude'   => 'nullable|numeric',
            'longitude'  => 'nullable|numeric',
            'last_seen_at' => 'nullable|date',
        ]);

        DeliveryMan::create($validated);

        return redirect()->route('delivery_men.index')->with('success', 'Delivery man added successfully');
    }

    public function edit(DeliveryMan $deliveryMan)
    {
        return view('delivery_men.edit', compact('deliveryMan'));
    }

    public function update(Request $request, DeliveryMan $deliveryMan)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'required|string|unique:delivery_men,phone,' . $deliveryMan->id,
            'status'     => 'required|in:available,busy,offline',
            'latitude'   => 'nullable|numeric',
            'longitude'  => 'nullable|numeric',
            'last_seen_at' => 'nullable|date',
        ]);

        $deliveryMan->update($validated);

        return redirect()->route('delivery_men.index')->with('success', 'Delivery man updated successfully');
    }

    public function destroy(DeliveryMan $deliveryMan)
    {
        $deliveryMan->delete();
        return redirect()->route('delivery_men.index')->with('success', 'Delivery man deleted successfully');
    }
}
