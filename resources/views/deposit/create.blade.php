@extends('layouts.app3')
@section('content')
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<style>
:root {
    --primary: #F26A00;
    --primary-soft: #ff8c3a;
    --dark: #0f172a;
    --gray: #64748b;
    --light: #f8fafc;
    --border: #e2e8f0;
    --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
}

body {
    font-family: 'Poppins', system-ui, sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    color: var(--dark);
    min-height: 100vh;
    overflow-x: hidden;
}

.deposit-container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 15px;
}

/* Header */
.page-header {
    text-align: center;
    margin-bottom: 40px;
}

.page-title {
    font-size: 2.3rem;
    font-weight: 700;
    color: var(--primary);
}

/* Combined Split Section */
.split-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 28px;
    margin-bottom: 40px;
}

@media (max-width: 992px) {
    .split-section {
        grid-template-columns: 1fr;
        gap: 25px;
    }
}

/* Left Column - Bank Accounts */
.accounts-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    height: fit-content;
}

.accounts-card h3 {
    color: var(--primary);
    margin-bottom: 22px;
    font-size: 1.5rem;
}

/* Bank Cards */
.bank-card {
    background: #fffaf0;
    border: 1px solid #fed7aa;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 18px;
}

.bank-card:last-child {
    margin-bottom: 0;
}

.bank-name {
    font-size: 1.28rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 12px;
}

.bank-detail {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    flex-wrap: wrap;
    gap: 8px;
}

.detail-label {
    color: var(--gray);
    font-weight: 500;
}

.detail-value {
    font-family: 'Courier New', monospace;
    font-weight: 600;
    background: white;
    padding: 6px 12px;
    border-radius: 8px;
}

/* Right Column - Deposit Form */
.form-card {
    background: white;
    border-radius: 20px;
    padding: 32px;
    box-shadow: var(--shadow);
}

.form-title {
    text-align: center;
    color: var(--primary);
    font-size: 1.6rem;
    margin-bottom: 28px;
    font-weight: 600;
}

.form-group {
    margin-bottom: 24px;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--gray);
}

.form-control {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid var(--border);
    border-radius: 12px;
    font-size: 1rem;
}

.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(242, 106, 0, 0.15);
    outline: none;
}

.submit-btn {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #F26A00, #FF8C00);
    color: white;
    border: none;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
    box-shadow: 0 6px 20px rgba(242, 106, 0, 0.3);
}

.submit-btn:hover {
    transform: translateY(-3px);
}

/* History Section */
.history-card {
    background: white;
    border-radius: 20px;
    padding: 28px;
    box-shadow: var(--shadow);
}
</style>

<div class="deposit-container">

    <div class="page-header">
        <h1 class="page-title">Add Funds</h1>
        <p style="color: var(--gray); font-size: 1.1rem;">
            Welcome back, <strong>{{ auth()->user()->name }}</strong> 
            • Balance: <strong>₦{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status', 'approved')->sum('amount'), 2) }}</strong>
        </p>
    </div>

    <!-- Combined Accounts + Form Section -->
    <div class="split-section">

        <!-- LEFT: Bank Accounts -->
        <div class="accounts-card">
            <h3><i class="fas fa-building-columns"></i> Company Deposit Accounts</h3>

            <!-- Polaris Bank -->
            <div class="bank-card">
                <div class="bank-name">Polaris Bank</div>
                <div class="bank-detail">
                    <span class="detail-label">Account Number</span>
                    <span class="detail-value" id="polarisAcc">4092294988</span>
                    <button onclick="copyToClipboard('polarisAcc')" style="background:none;border:none;color:var(--primary);font-size:1.4rem;cursor:pointer;">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
                <div class="bank-detail">
                    <span class="detail-label">Account Name</span>
                    <span>Farmers Market Ads Ventures</span>
                </div>
            </div>

            <!-- Moniepoint -->
            <div class="bank-card">
                <div class="bank-name">Moniepoint</div>
                <div class="bank-detail">
                    <span class="detail-label">Account Number</span>
                    <span class="detail-value" id="moniepointAcc">5242715320</span>
                    <button onclick="copyToClipboard('moniepointAcc')" style="background:none;border:none;color:var(--primary);font-size:1.4rem;cursor:pointer;">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
                <div class="bank-detail">
                    <span class="detail-label">Account Name</span>
                    <span>Farmers Markets Ads Ventures</span>
                </div>
            </div>
        </div>

        <!-- RIGHT: Deposit Form -->
        <div class="form-card">
            <h2 class="form-title">Make a Deposit</h2>

            @if($errors->any())
                <div style="background:#fee2e2;color:#991b1b;padding:15px;border-radius:12px;margin-bottom:20px;">
                    <ul style="margin:0;padding-left:20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="depositForm" action="{{ route('deposits.store') }}" method="POST">
                @csrf
                <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                <input type="hidden" name="email" value="{{ auth()->user()->email }}">

                <div class="form-group">
                    <label class="form-label">Deposit Amount (₦)</label>
                    <input type="number" name="amount" class="form-control" required min="2000" placeholder="Minimum ₦2,000">
                </div>

                <div class="form-group">
                    <label class="form-label">Your Account Number</label>
                    <input type="text" name="account_number" class="form-control" required maxlength="10" placeholder="Your 10-digit account number">
                </div>

                <div class="form-group">
                    <label class="form-label">Your Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" required placeholder="e.g. GTBank, Zenith, Access">
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="fas fa-paper-plane"></i> Submit Deposit Request
                </button>
            </form>
        </div>

    </div>

    <!-- Recent Deposits History -->
    <div class="history-card">
        <h2 class="form-title" style="text-align:left; margin-bottom:20px;">Recent Deposits</h2>
        @if($deposits->isEmpty())
            <p style="text-align:center; padding:60px 20px; color:#64748b;">No deposits found yet.</p>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#fffaf0;">
                            <th style="padding:14px; text-align:left;">Amount</th>
                            <th style="padding:14px; text-align:center;">Status</th>
                            <th style="padding:14px; text-align:center;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deposits as $deposit)
                        <tr>
                            <td style="padding:14px; font-weight:600;">₦{{ number_format($deposit->amount, 2) }}</td>
                            <td style="padding:14px; text-align:center;">
                                <span style="padding:6px 16px; border-radius:50px; background:#d1fae5; color:#065f46;">
                                    {{ ucfirst($deposit->status ?? 'Pending') }}
                                </span>
                            </td>
                            <td style="padding:14px; text-align:center;">{{ $deposit->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

<script>
function copyToClipboard(id) {
    const text = document.getElementById(id).textContent.trim();
    navigator.clipboard.writeText(text).then(() => {
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: 'Account number copied',
            timer: 1600,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });
}

// Form Confirmation
document.getElementById('depositForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const amount = parseFloat(this.amount.value);

    if (amount < 2000) {
        Swal.fire({ icon: 'warning', title: 'Minimum ₦2,000' });
        return;
    }

    Swal.fire({
        title: 'Confirm Deposit',
        html: `Amount: <strong>₦${amount.toLocaleString()}</strong><br>Proceed with deposit?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#F26A00',
    }).then(result => {
        if (result.isConfirmed) {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Submitting...`;
            this.submit();
        }
    });
});
</script>
@endsection