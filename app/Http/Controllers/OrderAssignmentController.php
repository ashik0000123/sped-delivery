<?php

namespace App\Http\Controllers;

use App\Models\OrderAssignment;
use App\Models\Order;
use App\Models\DeliveryMan;
use Illuminate\Http\Request;

class OrderAssignmentController extends Controller
{
    public function index() {
        $assignments = OrderAssignment::with('order', 'deliveryMan')->latest()->get();
        return view('order_assignments.index', compact('assignments'));
    }

    public function create() {
        $orders = Order::all();
        $deliveryMen = DeliveryMan::all();
        return view('order_assignments.create', compact('orders','deliveryMen'));
    }

    public function store(Request $request) {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'delivery_man_id' => 'required|exists:delivery_men,id',
            'distance_m' => 'required|integer',
            'assigned_at' => 'required|date',
        ]);

        OrderAssignment::create($request->all());
        return redirect()->route('order_assignments.index')->with('success','Assignment created successfully.');
    }
}
