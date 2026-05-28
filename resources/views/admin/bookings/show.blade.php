@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Booking #{{ $booking->id }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>User:</strong> {{ $booking->user->name }}</p>
                    <p><strong>Email:</strong> {{ $booking->user->email }}</p>
                    <p><strong>KTP:</strong> {{ $booking->ktp }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>iPhone:</strong> {{ $booking->iphone->name }}</p>
                    <p><strong>Dates:</strong> {{ $booking->start_date->format('d M Y') }} - {{ $booking->end_date->format('d M Y') }}</p>
                    <p><strong>Total:</strong> Rp {{ number_format($booking->total, 0) }}</p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <p><strong>Status:</strong></p>
                    @if($booking->status === 'pending')
                        <span class="badge bg-warning text-dark">Menunggu</span>
                    @elseif($booking->status === 'approved')
                        <span class="badge bg-success">Diterima</span>
                    @elseif($booking->status === 'active')
                        <span class="badge bg-primary">Aktif</span>
                    @elseif($booking->status === 'rejected')
                        <span class="badge bg-danger">Ditolak</span>
                    @else
                        <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                    @endif
                </div>
                <div class="col-md-4">
                    <p><strong>Payment:</strong></p>
                    @if($booking->payment_status === 'paid')
                        <span class="badge bg-success">Lunas</span>
                    @elseif(in_array($booking->status, ['approved', 'confirmed', 'active'], true))
                        <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                    @else
                        <span class="badge bg-info text-dark">{{ ucfirst($booking->payment_status) }}</span>
                    @endif
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <p><strong>Biaya Sewa:</strong></p>
                    <p>Rp {{ number_format($booking->rental_fee, 0) }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Deposit:</strong></p>
                    <p>Rp {{ number_format($booking->deposit_amount, 0) }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Total Awal:</strong></p>
                    <p>Rp {{ number_format($booking->grand_total, 0) }}</p>
                </div>
            </div>

            <div class="alert alert-info mb-4">
                Deposit keamanan akan dikembalikan saat unit dikembalikan dalam kondisi semula setelah dicek admin.
            </div>

            @if(in_array($booking->status, ['approved', 'confirmed', 'active'], true) && in_array($booking->payment_status, ['pending', 'unpaid'], true))
                <div class="alert alert-warning mb-4">
                    Menunggu pembayaran lokal dari user. Tidak ada gateway eksternal yang dipakai.
                </div>
            @endif

            @if($booking->return_status === 'requested')
                <div class="alert alert-info mb-4">
                    User sudah mengajukan pengembalian. Konfirmasi apakah iPhone sudah dikembalikan atau belum.
                </div>
            @elseif($booking->return_status === 'returned')
                <div class="alert alert-success mb-4">
                    iPhone sudah dikembalikan. Booking sudah selesai.
                </div>
            @elseif($booking->return_status === 'not_returned')
                <div class="alert alert-danger mb-4">
                    Admin menandai iPhone belum dikembalikan.
                </div>
            @endif

            @if($booking->notes)
                <div class="mb-4">
                    <p><strong>Notes:</strong></p>
                    <p>{{ $booking->notes }}</p>
                </div>
            @endif

            <div class="d-flex gap-2">
                @if($booking->status === 'pending')
                    <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Approve</button>
                    </form>
                    <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </form>
                @elseif($booking->return_status === 'requested')
                    <form action="{{ route('admin.bookings.return-confirm', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Confirm Returned</button>
                    </form>
                    <form action="{{ route('admin.bookings.return-not-yet', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning">Not Yet Returned</button>
                    </form>
                @endif
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Back to Bookings</a>
            </div>
        </div>
    </div>
</div>
@endsection
