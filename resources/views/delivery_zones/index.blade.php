@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Delivery Zones</h1>
    <a href="{{ route('delivery_zones.create') }}" class="btn btn-primary mb-3">Add New Zone</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Restaurant</th>
                <th>Type</th>
                <th>Polygon</th>
                <th>Center (lat,lng)</th>
                <th>Radius (m)</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($zones as $zone)
                <tr>
                    <td>{{ $zone->restaurant->name }}</td>
                    <td>{{ $zone->type }}</td>
                    <td>{{ $zone->polygon ? json_encode($zone->polygon) : '-' }}</td>
                    <td>{{ $zone->center_lat ? $zone->center_lat.','.$zone->center_lng : '-' }}</td>
                    <td>{{ $zone->radius_m ?? '-' }}</td>
                    <td>{{ $zone->active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('delivery_zones.edit', $zone->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('delivery_zones.destroy', $zone->id) }}" method="POST" style="display:inline-block;">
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
