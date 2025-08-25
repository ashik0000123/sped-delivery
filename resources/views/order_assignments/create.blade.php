@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Order Assignment</h1>
    <form action="{{ route('order_assignments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Order</label>
            <select name="order_id" class="form-control" required>
                <option value="">Select Order</option>
                @foreach($orders as $order)
                    <option value="{{ $order->id }}">#{{ $order->id }} - {{ $order->address }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Delivery Man</label>
            <select name="delivery_man_id" class="form-control" required>
                <option value="">Select Delivery Man</option>
                @foreach($deliveryMen as $dm)
                    <option value="{{ $dm->id }}">{{ $dm->name }} ({{ $dm->status }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Distance (meters)</label>
            <input type="number" name="distance_m" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Assigned At</label>
            <input type="datetime-local" name="assigned_at" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Assign Order</button>
    </form>
</div>
@endsection
