@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Admin Dashboard</h1>

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Products</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Iphone::count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pending Bookings</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Booking::where('status', 'pending')->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\User::count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format(\App\Models\Booking::where('payment_status', 'paid')->sum('total'), 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-block mb-2">Manage Products</a>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary btn-block mb-2">Add Product</a>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-block">View All Bookings</a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-success btn-block mt-2">Reports</a>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Pending Bookings</h6>
                    <a href="{{ route('admin.bookings.index') }}">See all</a>
                </div>
                <div class="card-body">
                    @if($pendingBookings->isEmpty())
                        <p class="text-gray-600 mb-0">No pending bookings right now.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>iPhone</th>
                                        <th>Dates</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingBookings as $booking)
                                        <tr>
                                            <td>{{ $booking->user->name }}<br><small>{{ $booking->user->email }}</small></td>
                                            <td>{{ $booking->iphone->name }}</td>
                                            <td>{{ $booking->start_date->format('d M Y') }} - {{ $booking->end_date->format('d M Y') }}</td>
                                            <td>Rp {{ number_format($booking->total, 0) }}</td>
                                            <td>
                                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-primary">Review</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Products Overview</h6>
            <a href="{{ route('admin.products.index') }}">Manage all</a>
        </div>
        <div class="card-body">
            @if($products->isEmpty())
                <p class="text-gray-600 mb-0">No products available.</p>
            @else
                <div class="row">
                    @foreach($products as $product)
                        <div class="col-12 col-sm-6 col-lg-3 mb-4">
                            <div class="card h-100">
                                @if($product->thumbnail_url)
                                    <img src="{{ $product->thumbnail_url }}" class="card-img-top" alt="{{ $product->name }}" style="height: 180px; object-fit: cover;">
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title font-weight-bold mb-1">{{ $product->name }}</h6>
                                    <p class="card-text text-muted mb-2">{{ $product->storage }} • {{ $product->color }}</p>
                                    <p class="card-text mb-1"><strong>Stock:</strong> {{ $product->stock }}</p>
                                    <p class="card-text mb-0"><strong>Harga:</strong> Rp {{ number_format($product->price_day, 0) }}/hari</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center">
                    {{ $products->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
