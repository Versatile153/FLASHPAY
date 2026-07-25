@extends('layouts.app1')

@section('content')
<style>
    a {
        text-decoration: none !important;
    }

    /* Improved styling for responsiveness */
    .form-control, .form-select {
        font-size: 15px !important;
    }
    .form-control::placeholder {
        font-size: 14px !important;
    }
    .card {
        border-radius: 12px;
    }
    .btn-primary {
        background: #F26A00;
        border: none;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-10">
            <div class="card shadow-lg">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h2 class="mb-2">Deposit Confirmation</h2>
                        <p class="text-muted" style="font-size: 14px;">
                            Please provide proof of your payment below. Processing can take up to 24 hours.
                        </p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#accountModal">Reveal Account</button>
                    </div>

                    <!-- Account Details Modal -->
                    <div class="modal fade" id="accountModal" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Company Account Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <p><strong>Bank:</strong>Globus Bank</p>
                                    <p><strong>Account Number:</strong> <span id="accountNumber">1000404816</span>
                                        <button class="btn btn-sm btn-outline-secondary" onclick="copyAccountNumber()">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </p>
                                    <p><strong>Account Name:</strong> Digital Online Product Company Ltd.</p>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('proof') }}" method="POST" id="depositForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="number" class="form-control" id="amount" name="amount" min="500" max="100000"
                                       placeholder="Enter deposit amount" value="{{ old('amount', session('deposit_data.amount')) }}" required>
                                @error('amount')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <select class="form-select" id="payment_method" name="payment_method" required readonly>
                                    <option value="bank" {{ old('payment_method', session('deposit_data.payment_method')) == 'bank' ? 'selected' : '' }}>Bank</option>
                                    <option value="paypal" {{ old('payment_method', session('deposit_data.payment_method')) == 'paypal' ? 'selected' : '' }}>PayPal</option>
                                    <option value="stripe" {{ old('payment_method', session('deposit_data.payment_method')) == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                </select>
                                @error('payment_method')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 mb-3">
                                <label for="payment_proof" class="form-label">Upload Payment Proof</label>
                                <input type="file" class="form-control" id="payment_proof" name="payment_proof" accept="image/*,application/pdf" required>
                                <small class="text-muted">Accepted formats: JPG, PNG, PDF</small>
                                @error('payment_proof')<div class="text-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Submit Proof</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyAccountNumber() {
        let accountNumber = document.getElementById("accountNumber").innerText;
        navigator.clipboard.writeText(accountNumber).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'Account number copied to clipboard.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
        }).catch(err => console.error("Failed to copy: ", err));
    }

    @if(session('success'))
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Success!",
                text: "{{ session('success') }}",
                icon: "success",
                confirmButtonText: "OK"
            });
        });
    @endif
</script>

@endsection
