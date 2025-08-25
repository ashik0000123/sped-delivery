@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Order Assignments</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('order_assignments.create') }}" class="btn btn-primary mb-3">Create New Assignment</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Order</th>
                <th>Delivery Man</th>
                <th>Distance (m)</th>
                <th>Status</th>
                <th>Assigned At</th>
                <th>Responded At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $assignment)
                <tr>
                    <td>{{ $assignment->id }}</td>
                    <td>#{{ $assignment->order->id }} - {{ $assignment->order->address }}</td>
                    <td>{{ $assignment->deliveryMan->name }}</td>
                    <td>{{ $assignment->distance_m }}</td>
                    <td>{{ ucfirst($assignment->status) }}</td>
                    <td>{{ $assignment->assigned_at }}</td>
                    <td>{{ $assignment->responded_at ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No assignments found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
