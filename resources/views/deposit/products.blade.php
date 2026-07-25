@extends('layouts.app3')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 6px 20px rgba(0, 0, 0, 0.12);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f1f5f9;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-light);
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text-dark);
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<div class="advertise-section">
    <style>
        .advertise-section {
            padding: 15px;
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }
        .advertise-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .advertise-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .package-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            margin-bottom: 25px;
        }
        .package-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: var(--shadow-light);
            padding: 15px;
            width: 100%;
            max-width: 300px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border-top: 3px solid #F26A00;
        }
        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        .package-card.active {
            border: 2px solid #F26A00;
        }
        .package-card h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        .package-card .amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: #F26A00;
            margin-bottom: 10px;
        }
        .package-card .description {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 10px;
        }
        .package-card .select-btn {
            padding: 8px 15px;
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .package-card .select-btn:hover {
            background: linear-gradient(135deg, #e65c00, #FF8C00);
        }
        .form-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: var(--shadow-light);
            padding: 20px;
            width: 100%;
            max-width: 600px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 10px 12px;
            font-size: 0.85rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fafafa;
            transition: all 0.3s ease;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: #F26A00;
            box-shadow: 0 0 5px rgba(242, 106, 0, 0.2);
            outline: none;
        }
        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }
        .submit-btn {
            width: 100%;
            padding: 10px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        .submit-btn:hover:not(:disabled) {
            background: linear-gradient(135deg, #e65c00, #FF8C00);
            transform: translateY(-2px);
        }
        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .spinner {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 3px solid #fff;
            border-top: 3px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        .submit-btn.loading .spinner { display: block; }
        .submit-btn.loading span { opacity: 0; }

        @media (min-width: 768px) {
            .advertise-header h3 { font-size: 2rem; }
            .package-card { max-width: 320px; }
            .package-card h4 { font-size: 1.4rem; }
            .package-card .amount { font-size: 1.8rem; }
            .package-card .description { font-size: 0.9rem; }
            .package-card .select-btn { padding: 10px 20px; font-size: 1rem; }
            .form-container { padding: 25px; }
            .form-label { font-size: 1rem; }
            .form-input, .form-select, .form-textarea { padding: 12px 15px; font-size: 0.9rem; }
            .submit-btn { padding: 12px; font-size: 1rem; }
        }

        @media (max-width: 480px) {
            .advertise-header h3 { font-size: 1.3rem; }
            .package-card { padding: 12px; }
            .package-card h4 { font-size: 1.1rem; }
            .package-card .amount { font-size: 1.3rem; }
            .package-card .description { font-size: 0.8rem; }
            .package-card .select-btn { padding: 6px 12px; font-size: 0.85rem; }
            .form-container { padding: 15px; }
            .form-label { font-size: 0.85rem; }
            .form-input, .form-select, .form-textarea { padding: 8px 10px; font-size: 0.8rem; }
            .submit-btn { padding: 8px; font-size: 0.85rem; }
            .form-textarea { min-height: 80px; }
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
    </style>

    <div class="advertise-header">
        <h3>Choose a Package to Advertise</h3>
    </div>

    <div class="package-container">
        <div class="package-card" data-package="starter" data-amount="5000">
            <h4>Starter</h4>
            <div class="amount">₦5,000</div>
            <div class="description">Perfect for small businesses starting out. Includes basic ad placement for 30 days.</div>
            <button class="select-btn">Select Package</button>
        </div>
        <div class="package-card" data-package="pro" data-amount="25000">
            <h4>Pro</h4>
            <div class="amount">₦25,000</div>
            <div class="description">Ideal for growing businesses. Features premium ad placement and analytics for 60 days.</div>
            <button class="select-btn">Select Package</button>
        </div>
        <div class="package-card" data-package="elite" data-amount="50000">
            <h4>Elite</h4>
            <div class="amount">₦50,000</div>
            <div class="description">Best for established brands. Offers top-tier ad exposure and priority support for 90 days.</div>
            <button class="select-btn">Select Package</button>
        </div>
    </div>

    <div class="form-container" id="advertise-form-container" style="display: none;">
        <form id="advertise-form" method="POST" action="{{ route('advertise.store') }}">
            @csrf
            <input type="hidden" name="package" id="package-input">
            <input type="hidden" name="investment_amount" id="investment-amount-input">

            <div class="form-group">
                <label class="form-label">Product Category *</label>
                <select name="product_category" class="form-select" required>
                    <option value="">Select a category</option>
                    <option value="food">Food</option>
                    <option value="electronics">Electronics</option>
                    <option value="electrical">Electrical</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Product Name *</label>
                <input type="text" name="product_name" class="form-input" required placeholder="e.g., Smart TV">
            </div>

            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-textarea" required placeholder="Describe your product"></textarea>
            </div>

            <button type="submit" class="submit-btn" id="submit-btn"><span>Place Advert</span><div class="spinner"></div></button>
        </form>
    </div>
</div>

<script>
    const packageCards = document.querySelectorAll('.package-card');
    const formContainer = document.getElementById('advertise-form-container');
    const packageInput = document.getElementById('package-input');
    const investmentAmountInput = document.getElementById('investment-amount-input');
    const form = document.getElementById('advertise-form');
    const submitBtn = document.getElementById('submit-btn');

    packageCards.forEach(card => {
        card.addEventListener('click', function () {
            packageCards.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const packageName = this.getAttribute('data-package');
            const amount = this.getAttribute('data-amount');
            packageInput.value = packageName;
            investmentAmountInput.value = amount;
            formContainer.style.display = 'block';
            Swal.fire({
                title: `${packageName.charAt(0).toUpperCase() + packageName.slice(1)} Package`,
                text: this.querySelector('.description').textContent,
                icon: 'info',
                confirmButtonColor: '#F26A00'
            });
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        setTimeout(() => {
            Swal.fire({
                title: 'Confirm Advertisement',
                html: `<p><strong>Package:</strong> ${packageInput.value}</p>
                       <p><strong>Amount:</strong> ₦${investmentAmountInput.value}</p>
                       <p><strong>Category:</strong> ${this.product_category.value}</p>
                       <p><strong>Product:</strong> ${this.product_name.value}</p>
                       <p><strong>Description:</strong> ${this.description.value}</p>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                confirmButtonColor: '#F26A00',
                cancelButtonColor: '#d1d5db'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                } else {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('loading');
                }
            });
        }, 2000); // Spinner spins for 2 seconds
    });
</script>

<style>
    .swal2-popup {
        font-size: 0.9rem;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--shadow-light);
    }
    .swal2-title { font-size: 1.3rem; }
    .swal2-html-container { font-size: 0.9rem; }
    @media (max-width: 480px) {
        .swal2-popup { font-size: 0.8rem; padding: 15px; border-radius: 8px; }
        .swal2-title { font-size: 1.1rem; }
        .swal2-html-container { font-size: 0.8rem; }
    }
</style>

@endsection