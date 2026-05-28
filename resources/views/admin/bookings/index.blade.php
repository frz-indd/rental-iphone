@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Booking Requests</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>iPhone</th>
                            <th>KTP</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->user->name }}<br><small>{{ $booking->user->email }}</small></td>
                                <td>{{ $booking->iphone->name }}</td>
                                <td>{{ $booking->ktp }}</td>
                                <td>{{ $booking->start_date->format('d M Y') }}<br>to {{ $booking->end_date->format('d M Y') }}</td>
                                <td>
                                    @if($booking->status === 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($booking->status === 'approved')
                                        <span class="badge bg-success">Diterima</span>
                                    @elseif($booking->status === 'active')
                                        <span class="badge bg-primary">Aktif</span>
                                    @elseif($booking->status === 'completed')
                                        <span class="badge bg-secondary">Selesai</span>
                                    @elseif($booking->status === 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                                    @endif
                                    @if($booking->return_status === 'requested')
                                        <br><span class="badge bg-info text-dark mt-1">Return Requested</span>
                                    @elseif($booking->return_status === 'returned')
                                        <br><span class="badge bg-success mt-1">Returned</span>
                                    @elseif($booking->return_status === 'not_returned')
                                        <br><span class="badge bg-danger mt-1">Not Returned</span>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($booking->total, 0) }}</td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-primary">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
