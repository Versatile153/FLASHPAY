@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<!-- Global Styles -->
<style>
    :root {
        --primary: #F26A00;
        --secondary: #551A8A;
        --primary-gradient: linear-gradient(135deg, #F26A00, #551A8A);
        --shadow-light: 0 2px 10px rgba(0, 0, 0, 0.1);
        --shadow-hover: 0 4px 15px rgba(0, 0, 0, 0.15);
        --text-dark: #2D1B4E;
        --text-light: #E5E7EB;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(145deg, #F9FAFB, #E5E7EB);
        transition: background 0.3s ease, color 0.3s ease;
    }
    body.night-mode {
        background: linear-gradient(145deg, #2D1B4E, #4B1C7A);
        color: var(--text-light);
    }
    .container-fluid {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    .page-wrapper {
        margin-top: 4rem;
        transition: margin-left 0.4s ease;
    }
    .sidebar.collapsed ~ .page-wrapper { margin-left: 80px; }
    .sidebar:not(.collapsed) ~ .page-wrapper { margin-left: 280px; }
    @media (max-width: 992px) {
        .page-wrapper, .sidebar.collapsed ~ .page-wrapper, .sidebar:not(.collapsed) ~ .page-wrapper {
            margin-left: 0;
            padding-top: 3rem;
        }
    }
</style>

<!-- SweetAlert2 Notifications -->
@if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session("error") }}',
                confirmButtonColor: '#F26A00',
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif

<div id="page-wrapper" class="page-wrapper">
    <div class="inner-page-wrapper">
        <div class="container-fluid addfunds">
            <!-- User Greeting -->
            <div class="user-greeting">
                <style>
                    .user-greeting {
                        background: var(--primary-gradient);
                        color: #fff;
                        border-radius: 15px;
                        box-shadow: var(--shadow-light);
                        padding: 20px;
                        margin-bottom: 2rem;
                        text-align: center;
                        position: relative;
                        overflow: hidden;
                        animation: fadeIn 0.5s ease-in;
                    }
                    .user-greeting::before {
                        content: '';
                        position: absolute;
                        top: -50%;
                        left: -50%;
                        width: 200%;
                        height: 200%;
                        background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0) 70%);
                        transform: rotate(30deg);
                        z-index: 0;
                    }
                    .user-greeting p {
                        position: relative;
                        z-index: 1;
                        margin: 0;
                        font-size: 1.25rem;
                        font-weight: 600;
                        line-height: 1.5;
                        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
                    }
                    .user-greeting b { font-weight: 700; color: #fff; }
                    @media (max-width: 768px) { .user-greeting p { font-size: 1.1rem; } }
                    @media (max-width: 576px) {
                        .user-greeting { padding: 15px; }
                        .user-greeting p { font-size: 1rem; }
                    }
                    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
                </style>
                <p>Hello <b>{{ auth()->user()->name }}</b>, Your Balance: <b>₦{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status', 'approved')->sum('total'), 2) }}</b></p>
            </div>

            <!-- Main Content -->
            <div class="row" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
                <!-- Left Column: Tabs -->
                <div class="col-md-6 col-sm-12" style="max-width: 560px; flex: 1 1 100%;">
                    <div class="tab-section">
                        <style>
                            .tab-section {
                                background: #fff;
                                border-radius: 15px;
                                box-shadow: var(--shadow-light);
                                overflow: hidden;
                                transition: all 0.3s ease;
                            }
                            body.night-mode .tab-section { background: #3E1366; }
                            .nav-tabs {
                                background: linear-gradient(145deg, #F9FAFB, #E5E7EB);
                                border-radius: 15px 15px 0 0;
                                padding: 10px;
                                display: flex;
                                justify-content: center;
                                border-bottom: none;
                            }
                            body.night-mode .nav-tabs { background: linear-gradient(145deg, #4B1C7A, #2D1B4E); }
                            .nav-item { flex: 1; text-align: center; }
                            .nav-link {
                                color: var(--text-dark);
                                font-weight: 600;
                                padding: 12px;
                                border-radius: 12px;
                                transition: all 0.3s ease;
                            }
                            body.night-mode .nav-link { color: var(--text-light); }
                            .nav-link.active {
                                background: var(--primary-gradient);
                                color: #fff;
                                box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
                            }
                            .nav-link:hover { color: var(--primary); }
                            .tab-content { padding: 20px; }
                        </style>
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item active">
                                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">
                                    <i class="fas fa-dollar-sign"></i> Sell Product
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">
                                    <i class="fas fa-history"></i> Funds History
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <!-- Sell Product Tab -->
                            <div class="tab-pane fade active in" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <style>
                                    .packages-container {
                                        display: grid;
                                        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                                        gap: 20px;
                                        width: 100%;
                                    }
                                    .package-card {
                                        background: #fff;
                                        border-radius: 12px;
                                        overflow: hidden;
                                        box-shadow: var(--shadow-light);
                                        transition: all 0.3s ease;
                                        position: relative;
                                        border-top: 4px solid var(--primary);
                                    }
                                    body.night-mode .package-card { background: #4B1C7A; }
                                    .package-card:hover {
                                        transform: translateY(-8px);
                                        box-shadow: var(--shadow-hover);
                                    }
                                    .package-card img {
                                        width: 100%;
                                        height: 140px;
                                        object-fit: cover;
                                        transition: transform 0.3s ease;
                                    }
                                    .package-card:hover img { transform: scale(1.05); }
                                    .card-body {
                                        padding: 20px;
                                        text-align: center;
                                    }
                                    .card-title {
                                        font-size: 1.1rem;
                                        font-weight: 700;
                                        color: var(--text-dark);
                                        margin-bottom: 10px;
                                    }
                                    body.night-mode .card-title { color: var(--text-light); }
                                    .card-text {
                                        font-size: 0.9rem;
                                        color: #666;
                                        margin-bottom: 15px;
                                    }
                                    body.night-mode .card-text { color: #D1D5DB; }
                                    .advert-btn {
                                        padding: 10px 20px;
                                        background: var(--primary-gradient);
                                        color: #fff;
                                        font-size: 0.9rem;
                                        font-weight: 600;
                                        border: none;
                                        border-radius: 25px;
                                        box-shadow: 0 2px 8px rgba(242, 106, 0, 0.3);
                                        cursor: pointer;
                                        transition: all 0.3s ease;
                                        width: 100%;
                                    }
                                    .advert-btn:hover {
                                        background: linear-gradient(135deg, #551A8A, #F26A00);
                                        transform: scale(1.05);
                                    }
                                    .overlay {
                                        display: none;
                                        position: fixed;
                                        top: 0;
                                        left: 0;
                                        width: 100%;
                                        height: 100%;
                                        background: rgba(0, 0, 0, 0.9);
                                        z-index: 9999;
                                        text-align: center;
                                        padding: 20px;
                                    }
                                    .overlay.show { display: flex; align-items: center; justify-content: center; }
                                    .overlay-img {
                                        max-width: 90%;
                                        max-height: 85vh;
                                        border-radius: 12px;
                                        box-shadow: var(--shadow-hover);
                                        transition: transform 0.3s ease;
                                    }
                                    .overlay-img:hover { transform: scale(1.02); }
                                    @media (max-width: 992px) { .packages-container { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); } }
                                    @media (max-width: 768px) {
                                        .package-card img { height: 120px; }
                                        .card-title { font-size: 1rem; }
                                        .card-text { font-size: 0.85rem; }
                                        .advert-btn { padding: 8px 15px; }
                                    }
                                    @media (max-width: 576px) {
                                        .package-card img { height: 110px; }
                                        .card-title { font-size: 0.95rem; }
                                        .card-text { font-size: 0.8rem; }
                                        .advert-btn { font-size: 0.85rem; padding: 7px 12px; }
                                    }
                                </style>

                                <script>
                                    @if(session('success'))
                                        Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('success') }}", confirmButtonColor: '#F26A00' });
                                    @endif
                                    @if(session('error'))
                                        Swal.fire({ icon: 'error', title: 'Error!', text: "{{ session('error') }}", confirmButtonColor: '#F26A00' });
                                    @endif
                                    @if ($errors->any())
                                        let errorList = "";
                                        @foreach ($errors->all() as $error)
                                            errorList += "{{ $error }}\n";
                                        @endforeach
                                        Swal.fire({ icon: 'warning', title: 'Validation Error!', text: errorList, confirmButtonColor: '#F26A00' });
                                    @endif
                                </script>

                                <div class="packages-container">
                                    @foreach($packages as $package)
                                        <div class="package-card">
                                            <img src="{{ $package['image'] }}" alt="{{ $package['name'] }}">
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $package['name'] }}</h5>
                                                <p class="card-text">Price: ₦{{ number_format($package['price'], 2) }}</p>
                                                <form action="{{ route('deposits.purchase', ['package' => $package['name']]) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="package_price" value="{{ $package['price'] }}">
                                                    <input type="hidden" name="package_name" value="{{ $package['name'] }}">
                                                    <button type="submit" class="advert-btn">Advertise</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div id="overlay" class="overlay">
                                    <img id="overlay-img" src="" alt="Advertisement">
                                </div>

                                <script>
                                    document.querySelectorAll('.package-card img').forEach(img => {
                                        img.addEventListener('click', () => {
                                            const overlay = document.getElementById('overlay');
                                            const overlayImg = document.getElementById('overlay-img');
                                            overlayImg.src = img.src;
                                            overlay.classList.add('show');
                                        });
                                    });
                                    document.getElementById('overlay').addEventListener('click', (e) => {
                                        if (e.target === e.currentTarget) e.currentTarget.classList.remove('show');
                                    });
                                </script>
                            </div>

                            <!-- Funds History Tab -->
                            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                <style>
                                    .deposit-table {
                                        width: 100%;
                                        background: #fff;
                                        border-radius: 12px;
                                        box-shadow: var(--shadow-light);
                                        overflow: hidden;
                                        border-top: 4px solid var(--primary);
                                    }
                                    body.night-mode .deposit-table { background: #4B1C7A; }
                                    .deposit-table table {
                                        width: 100%;
                                        border-collapse: collapse;
                                    }
                                    .deposit-table th {
                                        background: var(--secondary);
                                        color: #fff;
                                        font-weight: 600;
                                        font-size: 0.9rem;
                                        padding: 12px 15px;
                                        text-transform: uppercase;
                                    }
                                    .deposit-table td {
                                        padding: 12px 15px;
                                        font-size: 0.9rem;
                                        color: var(--text-dark);
                                        border-bottom: 1px solid #E5E7EB;
                                    }
                                    body.night-mode .deposit-table td { color: var(--text-light); border-bottom-color: #6B7280; }
                                    .deposit-table tr:hover td { background: rgba(242, 106, 0, 0.1); }
                                    .deposit-table .badge {
                                        padding: 6px 12px;
                                        border-radius: 20px;
                                        font-size: 0.8rem;
                                        font-weight: 500;
                                        color: #fff;
                                        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                                    }
                                    .deposit-table .badge-success { background: #28a745; }
                                    .deposit-table .badge-warning { background: #f39c12; }
                                    .deposit-table .badge-danger { background: #dc3545; }
                                    .deposit-table a {
                                        color: var(--primary);
                                        font-weight: 500;
                                        transition: all 0.3s ease;
                                    }
                                    .deposit-table a:hover { color: #e65c00; text-decoration: underline; }
                                    @media (max-width: 768px) {
                                        .deposit-table { border-radius: 0; box-shadow: none; border-top: none; }
                                        .deposit-table table { display: block; overflow-x: auto; }
                                        .deposit-table th, .deposit-table td { font-size: 0.85rem; padding: 10px; }
                                    }
                                    @media (max-width: 576px) {
                                        .deposit-table th, .deposit-table td { font-size: 0.8rem; padding: 8px; }
                                    }
                                </style>

                                <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-dark); margin-bottom: 20px; text-align: center;">Deposit History</h3>
                                <div class="deposit-table">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Receipt</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($deposits as $deposit)
                                                <tr>
                                                    <td>₦{{ number_format($deposit->amount, 2) }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $deposit->status == 'approved' ? 'success' : ($deposit->status == 'pending' ? 'warning' : 'danger') }}">
                                                            {{ ucfirst($deposit->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($deposit->receipt)
                                                            <a href="{{ asset('storage/' . $deposit->receipt) }}" target="_blank">View</a>
                                                        @else
                                                            None
                                                        @endif
                                                    </td>
                                                    <td>{{ $deposit->created_at->format('d M, Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Instructions -->
                <div class="col-md-6 col-sm-12" style="max-width: 560px; flex: 1 1 100%;">
                    <div class="instructions">
                        <style>
                            .instructions {
                                background: #fff;
                                border-radius: 15px;
                                box-shadow: var(--shadow-light);
                                padding: 20px;
                                position: relative;
                                overflow: hidden;
                                border-top: 4px solid var(--primary);
                            }
                            body.night-mode .instructions { background: #4B1C7A; }
                            .instructions h3 {
                                font-size: 1.4rem;
                                font-weight: 700;
                                color: var(--text-dark);
                                margin-bottom: 15px;
                                text-align: center;
                            }
                            body.night-mode .instructions h3 { color: var(--text-light); }
                            .instructions ul {
                                list-style: none;
                                padding: 0;
                            }
                            .instructions li {
                                position: relative;
                                padding-left: 30px;
                                margin-bottom: 10px;
                                font-size: 0.9rem;
                                color: #666;
                                transition: color 0.3s ease;
                            }
                            body.night-mode .instructions li { color: #D1D5DB; }
                            .instructions li:hover { color: var(--text-dark); }
                            body.night-mode .instructions li:hover { color: var(--text-light); }
                            .instructions li:before {
                                content: "\f058";
                                font-family: "Font Awesome 5 Free";
                                font-weight: 900;
                                color: var(--secondary);
                                position: absolute;
                                left: 0;
                                top: 2px;
                                font-size: 1rem;
                            }
                            .instructions .support {
                                background: linear-gradient(145deg, #F9FAFB, #E5E7EB);
                                padding: 10px;
                                border-radius: 12px;
                                font-size: 0.85rem;
                                color: var(--text-dark);
                                margin-top: 15px;
                                text-align: center;
                                box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
                            }
                            body.night-mode .instructions .support { background: linear-gradient(145deg, #4B1C7A, #2D1B4E); color: var(--text-light); }
                            .instructions .support a {
                                color: var(--primary);
                                font-weight: 600;
                                transition: color 0.3s ease;
                            }
                            .instructions .support a:hover { color: #e65c00; }
                            @media (max-width: 768px) {
                                .instructions h3 { font-size: 1.3rem; }
                                .instructions li { font-size: 0.85rem; }
                                .instructions .support { font-size: 0.8rem; }
                            }
                            @media (max-width: 576px) {
                                .instructions { padding: 15px; }
                                .instructions h3 { font-size: 1.2rem; }
                                .instructions li { font-size: 0.8rem; }
                            }
                        </style>

                        <h3>1. Selecting a Product</h3>
                        <ul>
                            <li>Browse products suited to your audience.</li>
                            <li>Check features, pricing, and demand.</li>
                            <li>List and promote on your platform.</li>
                        </ul>
                        <h3>2. Profit Strategies</h3>
                        <ul>
                            <li>Set competitive pricing with margins.</li>
                            <li>Boost visibility via ads and social media.</li>
                            <li>Reinvest profits to scale up.</li>
                        </ul>
                        <p class="support">Need help? <a href="/contact">Contact support</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form Submission Spinner -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll('.advert-btn').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const form = button.closest('form');
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                button.disabled = true;
                setTimeout(() => form.submit(), 1500);
            });
        });
    });
</script>

@endsection