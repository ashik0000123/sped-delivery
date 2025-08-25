@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Delivery Zone</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('delivery_zones.update', $deliveryZone->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Restaurant</label>
            <select name="restaurant_id" class="form-control" required>
                @foreach($restaurants as $restaurant)
                    <option value="{{ $restaurant->id }}" @if($deliveryZone->restaurant_id == $restaurant->id) selected @endif>
                        {{ $restaurant->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Type</label>
            <select name="type" class="form-control" required>
                <option value="polygon" @if($deliveryZone->type=='polygon') selected @endif>Polygon</option>
                <option value="radius" @if($deliveryZone->type=='radius') selected @endif>Radius</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Polygon (JSON array)</label>
            <textarea name="polygon" class="form-control">{{ $deliveryZone->polygon ? json_encode($deliveryZone->polygon) : '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Center Latitude</label>
            <input type="text" name="center_lat" class="form-control" value="{{ $deliveryZone->center_lat }}">
        </div>

        <div class="mb-3">
            <label>Center Longitude</label>
            <input type="text" name="center_lng" class="form-control" value="{{ $deliveryZone->center_lng }}">
        </div>

        <div class="mb-3">
            <label>Radius (meters)</label>
            <input type="number" name="radius_m" class="form-control" value="{{ $deliveryZone->radius_m }}">
        </div>

        <div class="mb-3">
            <label>Active</label>
            <input type="checkbox" name="active" value="1" @if($deliveryZone->active) checked @endif>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('delivery_zones.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
