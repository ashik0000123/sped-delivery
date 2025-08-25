@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Delivery Men</h1>
    <a href="{{ route('delivery_men.create') }}" class="btn btn-primary mb-3">Add Delivery Man</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Location (lat,lng)</th>
                <th>Last Seen</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deliveryMen as $dm)
                <tr>
                    <td>{{ $dm->name }}</td>
                    <td>{{ $dm->phone }}</td>
                    <td>{{ ucfirst($dm->status) }}</td>
                    <td>{{ $dm->latitude ? $dm->latitude.','.$dm->longitude : '-' }}</td>
                    <td>{{ $dm->last_seen_at ?? '-' }}</td>
                    <td>
                        <a href="{{ route('delivery_men.edit', $dm->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('delivery_men.destroy', $dm->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
