<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Auth')</title>

    {{-- Bootstrap Offline --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    {{-- Custom CSS --}}
    <style>
        body {
            background: linear-gradient(180deg, #ffffff, #f1f3f5);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 380px;
            background: #fff;
            border-radius: 14px;
            padding: 24px 22px;
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.06);
            animation: fadeIn 0.35s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .auth-title {
            font-weight: 600;
            margin-bottom: 18px;
            text-align: center;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-control {
            border-radius: 12px;
            padding: 11px 14px;
            border: 1px solid #dee2e6;
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            padding: 4px;
            color: #6c757d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle .icon {
            width: 20px;
            height: 20px;
            display: inline-block;
        }

        .password-toggle .icon-show { display: inline-block; }
        .password-toggle .icon-hide { display: none; }

        .password-toggle.showing .icon-show { display: none; }
        .password-toggle.showing .icon-hide { display: inline-block; }

        .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }

        .btn-auth {
            border-radius: 12px;
            padding: 11px;
            font-weight: 500;
        }

        .auth-footer {
            text-align: center;
            margin-top: 18px;
            font-size: 0.9rem;
            color: #6c757d;
        }

        .auth-footer a {
            text-decoration: none;
            font-weight: 500;
            color: #0d6efd;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <div class="auth-card">
        @yield('content')
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('click', function (e) {
            const toggle = e.target.closest('.password-toggle');
            if (!toggle) return;
            const wrapper = toggle.closest('.password-wrapper');
            if (!wrapper) return;
            const input = wrapper.querySelector('.password-input');
            if (!input) return;

            const isHidden = input.type === 'password';
            if (isHidden) {
                input.type = 'text';
                toggle.classList.add('showing');
                toggle.setAttribute('aria-pressed', 'true');
            } else {
                input.type = 'password';
                toggle.classList.remove('showing');
                toggle.setAttribute('aria-pressed', 'false');
            }
        });
    </script>
</body>

</html>
