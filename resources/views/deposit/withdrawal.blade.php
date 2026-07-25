@extends('layouts.app3')
@section('content')
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<style>
:root {
    --primary: #F26A00;
    --primary-dark: #e65c00;
    --text: #1e293b;
    --text-light: #64748b;
    --bg: #f8fafc;
    --card: #ffffff;
    --border: #e2e8f0;
    --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
    --radius: 20px;
}

body {
    font-family: 'Poppins', system-ui, sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
}

.withdraw-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 15px;
}

.page-title {
    font-size: 2.4rem;
    font-weight: 700;
    text-align: center;
    background: linear-gradient(90deg, #F26A00, #FF8C00);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 40px;
}

/* Investments Grid */
.investments-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 24px;
    margin-bottom: 50px;
}

.investment-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 28px;
    border: 1px solid var(--border);
    transition: all 0.3s ease;
}

.investment-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px -10px rgba(242, 106, 0, 0.18);
}

.card-header {
    font-size: 1.55rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 20px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 1rem;
}

.detail-row span:first-child {
    color: var(--text-light);
    font-weight: 500;
}

.detail-row strong {
    color: var(--text);
}

/* Buttons */
.btn-withdraw {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--primary), #FF8C00);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1.05rem;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 20px;
}

.btn-withdraw:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(242, 106, 0, 0.3);
}

.btn-disabled {
    width: 100%;
    padding: 14px;
    background: #e2e8f0;
    color: #94a3b8;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: not-allowed;
    margin-top: 20px;
}

/* Sidebar Cards */
.sidebar-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 28px;
    margin-bottom: 28px;
    border: 1px solid var(--border);
}

.section-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--primary);
    margin-bottom: 20px;
}

/* History Table */
.history-table {
    width: 100%;
    border-collapse: collapse;
}

.history-table th,
.history-table td {
    padding: 14px 10px;
    text-align: left;
    border-bottom: 1px solid var(--border);
}

.history-table th {
    background: #fffaf0;
    font-weight: 600;
    color: var(--primary);
}

.status-pending { color: #f59e0b; }
.status-approved { color: #10b981; }
.status-rejected { color: #ef4444; }

/* Responsive */
@media (max-width: 992px) {
    .investments-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .withdraw-container { padding: 20px 12px; }
    .page-title { font-size: 2rem; }
    .investment-card, .sidebar-card { padding: 22px; }
}
</style>

<div class="withdraw-container">

    <h1 class="page-title">Your Investments</h1>

    <div class="row">
        <!-- Main Investments Section -->
        <div class="col-lg-8">
            @php
                $investments = App\Models\Investment::where('user_id', auth()->id())->latest()->get();
            @endphp

            @if($investments->isEmpty())
                <div class="investment-card text-center py-5">
                    <i class="fas fa-chart-line fa-4x text-muted mb-4"></i>
                    <h4>You have no investments yet.</h4>
                    <a href="/advertise" class="btn-withdraw" style="max-width: 280px; margin: 20px auto 0; display: block;">
                        Start Investing Now
                    </a>
                </div>
            @else
                <div class="investments-grid">
                    @foreach($investments as $investment)
                        <div class="investment-card">
                            <div class="card-header">{{ ucfirst($investment->package) }} Package</div>
                            
                            <div class="detail-row">
                                <span>Invested Amount</span>
                                <strong>₦{{ number_format($investment->investment_amount, 2) }}</strong>
                            </div>
                            <div class="detail-row">
                                <span>Total Return</span>
                                <strong>₦{{ number_format($investment->total, 2) }}</strong>
                            </div>
                            <div class="detail-row">
                                <span>Start Date</span>
                                <strong>{{ $investment->start_date->format('M d, Y') }}</strong>
                            </div>
                            <div class="detail-row">
                                <span>End Date</span>
                                <strong>{{ $investment->end_date->format('M d, Y') }}</strong>
                            </div>
                            <div class="detail-row">
                                <span>Status</span>
                                <strong style="color: {{ $investment->status === 'completed' ? '#10b981' : '#f59e0b' }}">
                                    {{ ucfirst($investment->status) }}
                                </strong>
                            </div>

                            @if($investment->status == 'completed' && $investment->start_date->diffInDays(now()) >= 5 && $investment->total > 0)
                                <form action="{{ route('withdraw.submit', $investment->id) }}" method="POST" class="withdraw-form-{{ $investment->id }}">
                                    @csrf
                                    <button type="button" class="btn-withdraw" 
                                            onclick="confirmWithdrawal({{ $investment->id }}, {{ $investment->total }})">
                                        <i class="fas fa-money-bill-wave"></i> Withdraw Funds
                                    </button>
                                </form>
                            @elseif($investment->start_date->diffInDays(now()) < 5)
                                <div class="not-mature text-center mt-3" style="color:#f59e0b; font-weight:500;">
                                    Available in {{ 5 - $investment->start_date->diffInDays(now()) }} day(s)
                                </div>
                            @else
                                <button class="btn-disabled" disabled>Withdrawal Not Available</button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">

            <!-- Guidelines -->
            <div class="sidebar-card">
                <div class="section-title">Withdrawal Guidelines</div>
                <ul style="list-style:none; padding:0; font-size:0.98rem; color:var(--text-light);">
                    <li style="margin-bottom:12px; padding-left:24px; position:relative;">
                        <span style="position:absolute; left:0; color:var(--primary);">✔</span>
                        Only investments older than 5 days can be withdrawn
                    </li>
                    <li style="margin-bottom:12px; padding-left:24px; position:relative;">
                        <span style="position:absolute; left:0; color:var(--primary);">✔</span>
                        Maintain at least ₦500 after withdrawal
                    </li>
                    <li style="margin-bottom:12px; padding-left:24px; position:relative;">
                        <span style="position:absolute; left:0; color:var(--primary);">✔</span>
                        Processed during business hours (9 AM – 5 PM)
                    </li>
                    <li style="margin-bottom:12px; padding-left:24px; position:relative;">
                        <span style="position:absolute; left:0; color:var(--primary);">✔</span>
                        Requests processed in 1–3 business days
                    </li>
                </ul>
            </div>

            <!-- Withdrawal History -->
            <div class="sidebar-card">
                <div class="section-title">Withdrawal History</div>
                
                @if($withdrawals->isEmpty())
                    <p class="text-center text-muted py-5">No withdrawal history yet.</p>
                @else
                    <div style="overflow-x:auto;">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($withdrawals as $wd)
                                <tr>
                                    <td>{{ $wd->created_at->format('M d, Y') }}</td>
                                    <td>₦{{ number_format($wd->amount, 2) }}</td>
                                    <td class="status-{{ strtolower($wd->status) }}">{{ ucfirst($wd->status) }}</td>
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

<script>
// Confirm Withdrawal with Bank Details
function confirmWithdrawal(investmentId, total) {
    Swal.fire({
        title: 'Confirm Withdrawal',
        html: `
            <div style="text-align:left;">
                <p style="font-size:1.4rem; font-weight:700; color:#10b981; text-align:center;">
                    ₦${total.toLocaleString('en-NG', {minimumFractionDigits: 2})}
                </p>
                <p style="color:#475569; margin:15px 0;">Please enter your bank details:</p>
                <input id="acc_number" class="swal2-input" placeholder="Account Number" maxlength="11">
                <input id="bank_name" class="swal2-input" placeholder="Bank Name (e.g. GTBank)">
                <input id="acc_name" class="swal2-input" placeholder="Account Name">
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Submit Withdrawal',
        confirmButtonColor: '#F26A00',
        preConfirm: () => {
            const number = document.getElementById('acc_number').value.trim();
            const bank = document.getElementById('bank_name').value.trim();
            const name = document.getElementById('acc_name').value.trim();
            if (!number || !bank || !name) {
                Swal.showValidationMessage('All fields are required');
                return false;
            }
            return { number, bank, name };
        }
    }).then(result => {
        if (result.isConfirmed) {
            const form = document.querySelector(`.withdraw-form-${investmentId}`);
            form.insertAdjacentHTML('beforeend', `
                <input type="hidden" name="account_number" value="${result.value.number}">
                <input type="hidden" name="bank_name" value="${result.value.bank}">
                <input type="hidden" name="account_name" value="${result.value.name}">
            `);
            form.submit();
        }
    });
}
</script>

<!-- Session Messages -->
@if(session('success'))
    <script>
        Swal.fire({ icon: 'success', title: 'Success', text: '{{ session("success") }}', timer: 4000 });
    </script>
@endif
@if(session('error'))
    <script>
        Swal.fire({ icon: 'error', title: 'Error', text: '{{ session("error") }}' });
    </script>
@endif
@endsection