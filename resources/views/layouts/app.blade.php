<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sped Delivery Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #2ecca5;
            color: #fff;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #4eb62e;
            color: #fff;
        }
        .sidebar .nav-link {
            padding: 10px 20px;
        }
    </style>
</head>
<body>
    <div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar flex-shrink-0 p-3">
        <h4 class="mb-4 text-white">Sped Delivery</h4>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item mb-1">
                <a href="{{ route('restaurants.index') }}" class="btn btn-dark w-100 text-start">Restaurants</a>
            </li>
            <li class="nav-item mb-1">
                <a href="{{ route('orders.index') }}" class="btn btn-dark w-100 text-start">Orders</a>
            </li>
            <li class="nav-item mb-1">
                <a href="{{ route('delivery_zones.index') }}" class="btn btn-dark w-100 text-start">Delivery Zones</a>
            </li>
            <li class="nav-item mb-1">
                <a href="{{ route('delivery_men.index') }}" class="btn btn-dark w-100 text-start">Delivery Men</a>
            </li>
            <li class="nav-item mb-1">
                <a href="{{ route('order_assignments.index') }}" class="btn btn-dark w-100 text-start">Order Assignments</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        @yield('content') <!-- এখন Controller view load হবে এখানে -->
    </div>
</div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

