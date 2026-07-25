@extends('layouts.app3')
@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<style>
:root {
    --accent: #e67700;
    --accent-hover: #d16c00;
    --text: #1a1a1a;
    --text-light: #555;
    --border: #e0e0e0;
    --bg: #ffffff;
    --card-bg: #fafafa;
    --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
}

* {
    box-sizing: border-box;
}

body {
    font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
    background: var(--bg);
    color: var(--text);
    margin: 0;
    line-height: 1.6;
    overflow-x: hidden; /* Prevents horizontal scroll */
}

body.night-mode {
    --bg: #0d1117;
    --card-bg: #161b22;
    --text: #e6edf3;
    --text-light: #8b949e;
    --border: #30363d;
    --accent: #f59e0b;
}

/* Main Container */
.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 15px;
    width: 100%;
}

.section-title {
    font-size: 2.35rem;
    font-weight: 700;
    color: var(--accent);
    text-align: center;
    margin-bottom: 40px;
    letter-spacing: -0.6px;
}

/* Cards */
.card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 28px 24px;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
    margin-bottom: 28px;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 30px -10px rgba(230, 119, 0, 0.15);
}

.card-header {
    font-size: 1.55rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Balance */
.balance-amount {
    font-size: 2.6rem;
    font-weight: 700;
    color: var(--accent);
    margin: 12px 0 20px;
}

/* Buttons */
.btn-primary {
    background: var(--accent);
    color: white;
    padding: 14px 28px;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: var(--accent-hover);
    transform: translateY(-3px);
}

/* Referral Link */
.referral-box {
    display: flex;
    background: var(--bg);
    border: 2px solid var(--border);
    border-radius: 16px;
    padding: 6px;
    margin: 20px 0;
}

.referral-box input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 14px 18px;
    font-size: 1rem;
    color: var(--text);
}

.referral-box button {
    background: var(--accent);
    color: white;
    border: none;
    padding: 0 24px;
    border-radius: 12px;
    cursor: pointer;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

/* Tables */
.table-modern {
    width: 100%;
    border-collapse: collapse;
    background: var(--card-bg);
    border-radius: 16px;
    overflow: hidden;
}

.table-modern th {
    background: rgba(230, 119, 0, 0.08);
    padding: 16px 10px;
    text-align: left;
    font-weight: 600;
    color: var(--accent);
    font-size: 0.9rem;
}

.table-modern td {
    padding: 16px 10px;
    border-top: 1px solid var(--border);
    font-size: 0.97rem;
}

/* Status */
.status-badge {
    padding: 6px 14px;
    border-radius: 9999px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

/* Guidelines */
.guidelines-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

/* Modal */
#withdrawModal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.75);
    backdrop-filter: blur(10px);
    z-index: 10000;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: var(--card-bg);
    border-radius: 24px;
    width: 100%;
    max-width: 420px;
    margin: 15px;
    padding: 32px;
    box-shadow: 0 30px 60px -15px rgba(0,0,0,0.4);
}

/* ===================== RESPONSIVE FIXES ===================== */
@media (max-width: 992px) {
    .section-title { font-size: 2.1rem; }
    .card { padding: 24px 20px; }
}

@media (max-width: 768px) {
    .container { padding: 0 12px; }
    .stats-grid { grid-template-columns: 1fr; }
    .guidelines-grid { grid-template-columns: 1fr; gap: 20px; }
    .table-modern th,
    .table-modern td { padding: 12px 8px; font-size: 0.93rem; }
}

@media (max-width: 576px) {
    .card { padding: 22px 16px; }
    .balance-amount { font-size: 2.3rem; }
    .card-header { font-size: 1.4rem; }
    .referral-box input { font-size: 0.95rem; }
    .table-modern th,
    .table-modern td { font-size: 0.9rem; }
}

@media (max-width: 400px) {
    .profile-image { width: 100px; height: 100px; } /* if needed */
}
</style>

<div class="container">
    <h1 class="section-title">Referral Dashboard</h1>

    <!-- Stats Overview -->
    <div class="stats-grid">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-wallet"></i> Active Investments
            </div>
            <div class="balance-amount">₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status','active')->sum('total'), 2) }}</div>
            <a href="/withdraw" class="btn-primary">
                <i class="fas fa-money-bill-wave"></i> Withdraw Funds
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-gift"></i> Referral Commission
            </div>
            @php
                $totalCommission = \App\Models\ReferralWithdrawal::where('referrer_id', auth()->id())
                    ->where('withdrawn', false)
                    ->sum('commission_amount');
            @endphp
            <div class="balance-amount">₦{{ number_format($totalCommission, 2) }}</div>
            
            @if($totalCommission >= 200)
                <button onclick="openWithdrawModal()" class="btn-primary">
                    <i class="fas fa-arrow-up-right-from-square"></i> Withdraw Commission
                </button>
            @else
                <p style="color:#f59e0b; font-weight:500; margin-top:10px;">Minimum withdrawal: ₦200</p>
            @endif
        </div>
    </div>

    <!-- Refer & Earn -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-share-alt"></i> Refer & Earn (5% Commission)
        </div>
        <p style="color: var(--text-light); margin-bottom: 16px;">
            Share your link and earn 5% when your referrals make their first deposit.
        </p>
        
        <div class="referral-box">
            <input type="text" id="referralLink" value="{{ url('/register?ref='.auth()->user()->referral_code) }}" readonly>
            <button onclick="copyReferralLink()">
                <i class="fas fa-copy"></i>
            </button>
        </div>

        <div style="text-align:center; margin-top: 24px;">
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/register?ref='.auth()->user()->referral_code)) }}" target="_blank" style="margin:0 12px; font-size:2.1rem; color:#1877f2;">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?text=Join%20with%20my%20link:%20{{ urlencode(url('/register?ref='.auth()->user()->referral_code)) }}" target="_blank" style="margin:0 12px; font-size:2.1rem; color:#000;">
                <i class="fab fa-x-twitter"></i>
            </a>
            <a href="https://api.whatsapp.com/send?text=Join%20with%20my%20referral%20link:%20{{ urlencode(url('/register?ref='.auth()->user()->referral_code)) }}" target="_blank" style="margin:0 12px; font-size:2.1rem; color:#25d366;">
                <i class="fab fa-whatsapp"></i>
            </a>
        </div>
    </div>

    <!-- Withdrawal Requests & Referred Users Tables -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-list-check"></i> My Referral Withdrawal Requests
        </div>
        @php $withdrawalRequests = \App\Models\ReferralWithdrawalRequest::where('user_id', auth()->id())->latest()->get(); @endphp
        @if($withdrawalRequests->isEmpty())
            <p style="text-align:center; padding:50px 20px; color:var(--text-light);">No withdrawal requests yet.</p>
        @else
            <div style="overflow-x:auto; border-radius:12px;">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Account Name</th>
                            <th>Account No.</th>
                            <th>Bank</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($withdrawalRequests as $request)
                        <tr>
                            <td>{{ $request->created_at->format('d M Y') }}</td>
                            <td><strong>₦{{ number_format($request->amount, 2) }}</strong></td>
                            <td>{{ $request->account_name }}</td>
                            <td>{{ $request->account_number }}</td>
                            <td>{{ $request->bank }}</td>
                            <td><span class="status-badge status-{{ $request->status ?? 'pending' }}">{{ ucfirst($request->status ?? 'pending') }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif>
    </div>

    <!-- Referred Users -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-users"></i> Referred Users & Earnings
        </div>
        @if($referredUsers->isEmpty())
            <p style="text-align:center; padding:60px 20px; color:var(--text-light);">You haven't referred anyone yet.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Deposit</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Commission</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($referredUsers as $user)
                            @foreach($user->deposits as $deposit)
                                @php $commission = \App\Models\ReferralWithdrawal::where('deposit_id', $deposit->id)->first(); @endphp
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>₦{{ number_format($deposit->total ?? 0, 2) }}</td>
                                    <td>{{ $deposit->duration ?? '-' }} days</td>
                                    <td><span class="status-badge status-{{ $deposit->status }}">{{ ucfirst($deposit->status) }}</span></td>
                                    <td><strong>₦{{ number_format($commission->commission_amount ?? 0, 2) }}</strong></td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif>
    </div>

    <!-- Guidelines -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-info-circle"></i> Important Guidelines
        </div>
        <div class="guidelines-grid">
            <div>
                <h5 style="color:var(--accent);">Referral Earnings</h5>
                <ul style="padding-left: 20px; line-height: 2.1;">
                    <li>Earn <strong>5%</strong> commission on first deposit</li>
                    <li>Unlimited referrals allowed</li>
                    <li>Commission paid after approval</li>
                </ul>
            </div>
            <div>
                <h5 style="color:var(--accent);">Withdrawal Rules</h5>
                <ul style="padding-left: 20px; line-height: 2.1;">
                    <li>Minimum withdrawal: ₦200</li>
                    <li>Processing: 1–5 business days</li>
                    <li>Accurate bank details required</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Withdrawal Modal -->
<div id="withdrawModal">
    <div class="modal-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
            <h3 style="margin:0; color:var(--accent);">Withdraw Referral Commission</h3>
            <button onclick="closeWithdrawModal()" style="background:none; border:none; font-size:2rem; cursor:pointer;">×</button>
        </div>
        
        <form action="{{ route('referral.withdraw.store') }}" method="POST">
            @csrf
            <input type="hidden" name="amount" value="{{ $totalCommission }}">
            <p style="margin:20px 0; font-size:1.1rem;">
                <strong>Amount:</strong> ₦{{ number_format($totalCommission, 2) }}
            </p>
            <label style="display:block; margin:12px 0 6px;">Account Name</label>
            <input type="text" name="account_name" required placeholder="Full name on account" style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--border);">
            
            <label style="display:block; margin:12px 0 6px;">Account Number</label>
            <input type="text" name="account_number" required placeholder="Account number" style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--border);">
            
            <label style="display:block; margin:12px 0 6px;">Bank Name</label>
            <input type="text" name="bank" required placeholder="e.g. GTBank, Access, Zenith" style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--border);">
            
            <div style="margin-top:28px; display:flex; gap:12px;">
                <button type="submit" class="btn-primary" style="flex:1;">Submit Request</button>
                <button type="button" onclick="closeWithdrawModal()" style="flex:1; background:#6b7280; color:white; border:none; padding:14px; border-radius:12px;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function copyReferralLink() {
    const link = document.getElementById("referralLink");
    navigator.clipboard.writeText(link.value);
    Swal.fire({ icon: 'success', title: 'Copied!', text: 'Referral link copied', timer: 2000 });
}

function openWithdrawModal() {
    document.getElementById('withdrawModal').style.display = 'flex';
}

function closeWithdrawModal() {
    document.getElementById('withdrawModal').style.display = 'none';
}

@if(session('success'))
    Swal.fire({ icon: 'success', title: 'Success', text: '{{ session("success") }}', timer: 3500 });
@endif
@if(session('error'))
    Swal.fire({ icon: 'error', title: 'Error', text: '{{ session("error") }}' });
@endif
</script>
@endsection