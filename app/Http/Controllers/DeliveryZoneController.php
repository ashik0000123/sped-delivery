<?php

namespace App\Http\Controllers;

use App\Models\DeliveryZone;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class DeliveryZoneController extends Controller
{
    public function index()
    {
        $zones = DeliveryZone::with('restaurant')->get();
        return view('delivery_zones.index', compact('zones'));
    }

    public function create()
    {
        $restaurants = Restaurant::all();
        return view('delivery_zones.create', compact('restaurants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'type'          => 'required|in:polygon,radius',
            'polygon'       => 'nullable|array',
            'center_lat'    => 'nullable|numeric',
            'center_lng'    => 'nullable|numeric',
            'radius_m'      => 'nullable|integer',
            'active'        => 'boolean',
        ]);

        DeliveryZone::create($validated);

        return redirect()->route('delivery_zones.index')->with('success', 'Delivery zone added successfully');
    }

    public function edit(DeliveryZone $deliveryZone)
    {
        $restaurants = Restaurant::all();
        return view('delivery_zones.edit', compact('deliveryZone', 'restaurants'));
    }

    public function update(Request $request, DeliveryZone $deliveryZone)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'type'          => 'required|in:polygon,radius',
            'polygon'       => 'nullable|array',
            'center_lat'    => 'nullable|numeric',
            'center_lng'    => 'nullable|numeric',
            'radius_m'      => 'nullable|integer',
            'active'        => 'boolean',
        ]);

        $deliveryZone->update($validated);

        return redirect()->route('delivery_zones.index')->with('success', 'Delivery zone updated successfully');
    }

    public function destroy(DeliveryZone $deliveryZone)
    {
        $deliveryZone->delete();
        return redirect()->route('delivery_zones.index')->with('success', 'Delivery zone deleted successfully');
    }
}
