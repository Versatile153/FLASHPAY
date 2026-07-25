<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Farmers Market Ads</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-green: #2e7d32;
            --accent-orange: #ff8c00;
            --light-bg: #f8faf9;
        }

        body {
            background-color: var(--light-bg);
        }

        /* NAVBAR */
        .navbar {
            background-color: #fff;
            border-bottom: 2px solid var(--primary-green);
        }

        .navbar-brand {
            font-weight: bold;
            color: var(--primary-green) !important;
        }

        .back-link {
            color: var(--accent-orange);
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* CARD */
        .card {
            border: none;
            border-radius: 12px;
            border-top: 4px solid var(--primary-green);
        }

        /* BUTTON */
        .btn-brand {
            background-color: var(--primary-green);
            color: #fff;
            border: none;
        }

        .btn-brand:hover {
            background-color: #256628;
        }

        /* INPUT FOCUS */
        .form-control:focus {
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
        }

        /* SMALL TEXT */
        .subtitle {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar px-4 py-2 d-flex justify-content-between">
    <span class="navbar-brand">Farmers Market Ads</span>

    <a href="{{ route('login') }}" class="back-link">
        ← Back to Login
    </a>
</nav>

<!-- CONTENT -->
<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 420px;">
        
        <h4 class="text-center mb-2">Forgot Password</h4>

        <p class="text-center subtitle mb-4">
            Enter your email to receive a password reset link.
        </p>

        @if (session('status'))
            <div class="alert alert-success text-center">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label>Email Address</label>
                <input 
                    type="email" 
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="you@example.com"
                    required
                >

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-brand w-100">
                Send Reset Link
            </button>
        </form>

    </div>
</div>

</body>
</html>