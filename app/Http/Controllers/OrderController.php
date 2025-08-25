<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        $orders = Order::with('restaurant')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create() {
        $restaurants = Restaurant::all();
        return view('orders.create', compact('restaurants'));
    }

    public function store(Request $request) {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        Order::create($request->only([
            'restaurant_id',
            'address',
            'latitude',
            'longitude'
        ]));

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }
}
