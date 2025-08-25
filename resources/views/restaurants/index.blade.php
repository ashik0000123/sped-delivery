@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Restaurants</h1>
    <a href="{{ route('restaurants.create') }}" class="btn btn-primary mb-3">Add New Restaurant</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Address</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($restaurants as $restaurant)
                <tr>
                    <td>{{ $restaurant->name }}</td>
                    <td>{{ $restaurant->address }}</td>
                    <td>{{ $restaurant->latitude }}</td>
                    <td>{{ $restaurant->longitude }}</td>
                    <td>
                        <a href="{{ route('restaurants.edit', $restaurant->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('restaurants.destroy', $restaurant->id) }}" method="POST" style="display:inline-block;">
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
