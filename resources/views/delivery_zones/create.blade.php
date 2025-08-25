@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Delivery Zone</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('delivery_zones.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Restaurant</label>
            <select name="restaurant_id" class="form-control" required>
                @foreach($restaurants as $restaurant)
                    <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Type</label>
            <select name="type" class="form-control" required>
                <option value="polygon">Polygon</option>
                <option value="radius">Radius</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Polygon (JSON array of coordinates)</label>
            <textarea name="polygon" class="form-control" placeholder='[{"lat": xx, "lng": yy}, ...]'></textarea>
        </div>

        <div class="mb-3">
            <label>Center Latitude</label>
            <input type="text" name="center_lat" class="form-control">
        </div>

        <div class="mb-3">
            <label>Center Longitude</label>
            <input type="text" name="center_lng" class="form-control">
        </div>

        <div class="mb-3">
            <label>Radius (meters)</label>
            <input type="number" name="radius_m" class="form-control">
        </div>

        <div class="mb-3">
            <label>Active</label>
            <input type="checkbox" name="active" value="1" checked>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('delivery_zones.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
