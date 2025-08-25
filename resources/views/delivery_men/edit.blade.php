@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Delivery Man</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('delivery_men.update', $deliveryMan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $deliveryMan->name }}" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $deliveryMan->phone }}" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="available" @if($deliveryMan->status=='available') selected @endif>Available</option>
                <option value="busy" @if($deliveryMan->status=='busy') selected @endif>Busy</option>
                <option value="offline" @if($deliveryMan->status=='offline') selected @endif>Offline</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Latitude</label>
            <input type="text" name="latitude" class="form-control" value="{{ $deliveryMan->latitude }}">
        </div>

        <div class="mb-3">
            <label>Longitude</label>
            <input type="text" name="longitude" class="form-control" value="{{ $deliveryMan->longitude }}">
        </div>

        <div class="mb-3">
            <label>Last Seen At</label>
            <input type="datetime-local" name="last_seen_at" class="form-control" value="{{ $deliveryMan->last_seen_at ? $deliveryMan->last_seen_at->format('Y-m-d\TH:i') : '' }}">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('delivery_men.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
