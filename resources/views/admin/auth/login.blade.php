<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Digital Online Products</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #F26A00, #FF8C00);
            --shadow-light: 0 6px 20px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 10px 30px rgba(0, 0, 0, 0.15);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(150deg, #f1f5f9, #e2e8f0);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 15px;
            color: var(--text-dark);
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"%3E%3Cpath fill="%23F26A00" fill-opacity="0.1" d="M0,192L48,186.7C96,181,192,171,288,149.3C384,128,480,96,576,101.3C672,107,768,149,864,165.3C960,181,1056,171,1152,149.3C1248,128,1344,96,1392,80L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"%3E%3C/path%3E%3C/svg%3E') no-repeat center/cover;
            z-index: -1;
            animation: wave 10s infinite ease-in-out;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            animation: slideIn 0.8s ease-out;
            position: relative;
        }
        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        .login-header {
            background: var(--primary-gradient);
            padding: 25px;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0) 70%);
            animation: pulse 6s infinite ease-in-out;
        }
        .login-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .login-header svg {
            width: 24px;
            height: 24px;
            fill: #fff;
            animation: bounce 2s infinite;
        }
        .login-form {
            padding: 25px;
            background: var(--bg-light);
        }
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        .form-label {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 6px;
            display: block;
            transition: color 0.3s ease;
        }
        .form-input {
            width: 100%;
            padding: 12px 40px 12px 14px;
            font-size: 0.9rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #fff;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-input:focus {
            border-color: #F26A00;
            box-shadow: 0 0 6px rgba(242, 106, 0, 0.2);
            outline: none;
        }
        .form-input-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            fill: var(--text-muted);
            transition: fill 0.3s ease;
            cursor: pointer;
        }
        .form-input:focus + .form-input-icon {
            fill: #F26A00;
        }
        .form-error {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 5px;
            background: #fee2e2;
            padding: 6px 10px;
            border-radius: 6px;
            animation: shake 0.5s ease;
        }
        .form-checkbox {
            margin: 15px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .form-checkbox input {
            display: none;
        }
        .form-checkbox svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: var(--text-muted);
            stroke-width: 2;
            transition: stroke 0.3s ease, transform 0.3s ease;
        }
        .form-checkbox input:checked + svg {
            stroke: #F26A00;
            transform: scale(1.1);
        }
        .form-checkbox label {
            font-size: 0.9rem;
            color: var(--text-muted);
            user-select: none;
        }
        .login-btn {
            width: 100%;
            padding: 12px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(242, 106, 0, 0.2);
            transition: transform 0.3s ease, background 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }
        .login-btn:hover {
            background: linear-gradient(135deg, #e65c00, #F26A00);
            transform: scale(1.03);
        }
        .login-btn svg {
            width: 18px;
            height: 18px;
            fill: #fff;
            animation: spin 1.5s infinite linear;
            display: none;
        }
        .login-btn.loading svg {
            display: inline-block;
        }
        .login-btn.loading span {
            opacity: 0;
        }

        /* Animations */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.2); opacity: 0.4; }
        }
        @keyframes wave {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (min-width: 768px) {
            .login-container {
                max-width: 450px;
            }
            .login-header {
                padding: 35px;
            }
            .login-header h2 {
                font-size: 2rem;
            }
            .login-form {
                padding: 35px;
            }
            .form-group {
                margin-bottom: 25px;
            }
            .form-label {
                font-size: 1rem;
            }
            .form-input {
                padding: 12px 45px 12px 16px;
                font-size: 1rem;
            }
            .form-input-icon {
                width: 20px;
                height: 20px;
            }
            .login-btn {
                padding: 14px;
                font-size: 1.1rem;
            }
            .login-header svg {
                width: 28px;
                height: 28px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                border-radius: 10px;
            }
            .login-header {
                padding: 20px;
            }
            .login-header h2 {
                font-size: 1.4rem;
            }
            .login-form {
                padding: 20px;
            }
            .form-input {
                padding: 10px 35px 10px 12px;
                font-size: 0.85rem;
            }
            .form-input-icon {
                width: 16px;
                height: 16px;
            }
            .login-btn {
                padding: 10px;
                font-size: 0.9rem;
            }
            .login-header svg {
                width: 20px;
                height: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M12 2a10 10 0 00-7.35 16.76l.36.37L12 22l7-2.87.35-.37A10 10 0 0012 2zm0 18l-5 2.06a8 8 0 1110-2.06L12 20z"/>
                </svg>
                Admin Login
            </h2>
        </div>
        <form class="login-form" method="POST" action="{{ route('admin.login.submit') }}" id="login-form">
            @csrf
            @if ($errors->has('email'))
                <div class="form-error">
                    {{ $errors->first('email') }}
                </div>
            @endif
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}" required placeholder="e.g., admin@example.com">
                <svg class="form-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 2l-8 5-8-5h16zM4 18V8l8 5 8-5v10H4z"/>
                </svg>
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-input" required placeholder="Enter your password">
                <svg class="form-input-icon toggle-password" data-target="password" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path class="eye" d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                    <path class="eye-slash" d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5 1.13 0 2.22-.17 3.24-.48L3.41 5.29 2 6.71l14.29 14.29 1.41-1.41L5.83 7.71C8.14 6.07 10.97 4.5 12 4.5zm0 12.5c-2.76 0-5-2.24-5-5 0-.77.18-1.5.49-2.14l6.65 6.65c-.64.31-1.37.49-2.14.49zm5-2.14l-1.65-1.65c.31-.64.49-1.37.49-2.14 0-2.76-2.24-5-5-5-.77 0-1.5.18-2.14.49L10.14 8.5c.64-.31 1.37-.49 2.14-.49 2.76 0 5 2.24 5 5 0 .77-.18 1.5-.49 2.14z" style="display: none;"/>
                </svg>
            </div>
            <div class="form-checkbox">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm-9 14l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                <label for="remember">Remember Me</label>
            </div>
            <button type="submit" class="login-btn" id="login-btn">
                <span>Login</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M12 2a10 10 0 0110 10 10 10 0 01-10 10 10 10 0 01-10-10A10 10 0 0112 2zm2.71 11.29L12 16l-2.71-2.71a1 1 0 00-1.41 0 1 1 0 000 1.41l3.41 3.41a1 1 0 001.41 0l3.41-3.41a1 1 0 000-1.41 1 1 0 00-1.41 0z"/>
                </svg>
            </button>
        </form>
    </div>

    <script>
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(icon => {
            icon.addEventListener('click', function () {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const eye = this.querySelector('.eye');
                const eyeSlash = this.querySelector('.eye-slash');

                if (input.type === 'password') {
                    input.type = 'text';
                    eye.style.display = 'none';
                    eyeSlash.style.display = 'block';
                } else {
                    input.type = 'password';
                    eye.style.display = 'block';
                    eyeSlash.style.display = 'none';
                }
            });
        });

        // Form submission loading animation
        document.getElementById('login-form')?.addEventListener('submit', function (e) {
            const btn = document.getElementById('login-btn');
            btn.classList.add('loading');
            setTimeout(() => btn.classList.remove('loading'), 2000); // Simulate loading
        });
    </script>
</body>
</html>