@extends('layouts.app1')

@section('content')

<div class="container mt-4">
    <h2 class="text-center mb-4">My Deposits</h2>

    <div class="row">
    @foreach($deposits as $deposit)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    Deposit Details
                </div>
                <div class="card-body">
                    <h5 class="card-title">Amount: <strong class="text-success">N{{ number_format($deposit->amount, 2) }}</strong></h5>
                    <p class="card-text" style="font-size: 15px;"><strong>Payment Method:</strong> {{ ucfirst($deposit->payment_method) }}</p>
                    <p class="card-text" style="font-size: 15px;"><strong>Status:</strong> {{ ucfirst($deposit->status) }}</p>
                    <p class="card-text" style="font-size: 15px;"><strong>Date:</strong> {{ $deposit->created_at->format('F j, Y, g:i a') }}</p> <!-- Date added -->

                    <!-- Action buttons can go here -->
                    <!--<div class="d-flex justify-content-between">-->
                    <!--    <a href="#" class="btn btn-primary btn-sm">View</a>-->
                    <!--    <a href="#" class="btn btn-warning btn-sm">Update</a>-->
                    <!--</div>-->
                </div>
            </div>
        </div>
    @endforeach
</div>

    <!-- If no deposits -->
    @if($deposits->isEmpty())
        <div class="alert alert-info mt-4" role="alert">
            No deposits found.
        </div>
    @endif
</div>

@endsection
