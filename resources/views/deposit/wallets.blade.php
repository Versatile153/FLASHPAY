@extends('layouts.app3')

@section('content')

<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #F26A00;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --radius: 14px;
            --shadow: 0 4px 18px rgba(0,0,0,0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
        }

        .page-wrapper {
            max-width: 1200px;
            margin: 6rem auto 3rem;
            padding: 0 20px;
        }

        h2.section-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 25px;
        }

        /* ---------- Stats Section ---------- */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            transition: 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-title {
            font-size: 0.9rem;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
        }

        /* ---------- Deposit Cards ---------- */

        .deposit-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .deposit-card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            transition: 0.2s ease;
        }

        .deposit-card:hover {
            transform: translateY(-3px);
        }

        .deposit-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #fff;
        }

        .badge-approved { background: #16a34a; }
        .badge-pending { background: #f59e0b; }
        .badge-rejected { background: #dc2626; }

        .deposit-details {
            font-size: 0.85rem;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .deposit-details strong {
            color: var(--text);
        }

        .details-btn {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            font-weight: 500;
            cursor: pointer;
        }

        .details-btn:hover {
            opacity: 0.9;
        }

        /* ---------- Modal ---------- */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .modal.show {
            display: flex;
        }

        .modal-box {
            background: #fff;
            padding: 25px;
            border-radius: var(--radius);
            width: 90%;
            max-width: 400px;
            position: relative;
        }

        .modal-box h3 {
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 1.4rem;
            cursor: pointer;
            color: var(--muted);
        }

        .close-btn:hover {
            color: var(--primary);
        }

        @media(max-width:768px){
            .page-wrapper {
                margin-top: 5rem;
            }
        }
    </style>
</head>

@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", () => {
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session("success") }}',
            confirmButtonColor: '#F26A00'
        });
    });
</script>
@endif

<div class="page-wrapper">

    <!-- Financial Overview -->
    <h2 class="section-title">Financial Overview</h2>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">Approved Deposit</div>
            <div class="stat-value">₦{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status','approved')->sum('amount'),2) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Pending Deposit</div>
            <div class="stat-value">₦{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status','pending')->sum('amount'),2) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Withdrawable</div>
            <div class="stat-value">₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->where('status','active')->sum('total'),2) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Total Investment</div>
            <div class="stat-value">₦{{ number_format(App\Models\Investment::where('user_id', auth()->id())->sum('investment_amount'),2) }}</div>
        </div>
    </div>

    <!-- Deposit History -->
    <h2 class="section-title">Deposit History</h2>

    <div class="deposit-grid">
        @foreach($deposits as $deposit)
            <div class="deposit-card">
                <div class="deposit-header">
                    <strong>₦{{ number_format($deposit->amount,2) }}</strong>
                    <span class="badge badge-{{ $deposit->status }}">
                        {{ ucfirst($deposit->status) }}
                    </span>
                </div>

                <div class="deposit-details">
                    <div><strong>Bank:</strong> {{ $deposit->bank_name }}</div>
                    <div><strong>Package:</strong> {{ $deposit->packages }}</div>
                    <div><strong>Duration:</strong> {{ $deposit->duration }} days</div>
                    <div><strong>Date:</strong> {{ $deposit->created_at->format('d M Y') }}</div>
                </div>

                <button class="details-btn"
                    onclick="openModal('{{ $deposit->name }}','{{ $deposit->email }}','{{ $deposit->account_number }}')">
                    View Details
                </button>
            </div>
        @endforeach
    </div>

</div>

<!-- Modal -->
<div id="userModal" class="modal">
    <div class="modal-box">
        <span class="close-btn" onclick="closeModal()">×</span>
        <h3>User Details</h3>
        <p><strong>Name:</strong> <span id="modal-name"></span></p>
        <p><strong>Email:</strong> <span id="modal-email"></span></p>
        <p><strong>Account:</strong> <span id="modal-account"></span></p>
    </div>
</div>

<script>
function openModal(name,email,account){
    document.getElementById('modal-name').textContent=name;
    document.getElementById('modal-email').textContent=email;
    document.getElementById('modal-account').textContent=account;
    document.getElementById('userModal').classList.add('show');
}

function closeModal(){
    document.getElementById('userModal').classList.remove('show');
}
</script>

@endsection