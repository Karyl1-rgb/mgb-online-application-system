
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Login | MGB Online Application Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            background: #f3f6f7;
            font-family: Arial, Helvetica, sans-serif;
            color: #202c35;
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* GOVERNMENT HEADER */
        .government-header {
            min-height: 112px;
            padding: 17px 6%;
            display: flex;
            align-items: center;
            gap: 22px;
            background: linear-gradient(110deg, #001d1b, #006b6c);
            color: #ffffff;
        }

        .seal-placeholder {
            width: 80px;
            height: 80px;
            flex-shrink: 0;
            border: 3px dashed #d7e8e9;
            border-radius: 50%;
            background: #ffffff;
            color: #006b75;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 10px;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .header-text {
            font-family: Georgia, 'Times New Roman', serif;
            line-height: 1.35;
        }

        .header-text .republic {
            display: inline-block;
            font-size: 16px;
            padding-bottom: 3px;
            border-bottom: 1px solid rgba(255,255,255,.8);
        }

        .header-text .department {
            margin-top: 3px;
            font-size: 15px;
        }

        .header-text h1 {
            margin: 1px 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .header-text .office {
            font-size: 14px;
            letter-spacing: .3px;
        }

        /* LOGIN PAGE TITLE */
        .page-heading {
            padding: 10px 5.5%;
            background: #ffffff;
        }

        .page-heading h2 {
            margin: 0;
            color: #202c35;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* LOGIN HERO */
        .login-section {
            position: relative;
            flex: 1;
            min-height: 500px;
            display: flex;
            align-items: center;
            overflow: hidden;

            background-color: #edf5f4;
            background-image:
                linear-gradient(
                    90deg,
                    rgba(237, 246, 245, 1) 0%,
                    rgba(237, 246, 245, .98) 38%,
                    rgba(237, 246, 245, .75) 52%,
                    rgba(237, 246, 245, .08) 72%
                ),
                url("{{ asset('images/mgb-building.jpg') }}");

            background-position: center 65%;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 390px;
            margin-left: 11%;
            padding: 28px 30px;
            background: #ffffff;
            border-radius: 4px;
            border-top: 5px solid #087779;
            box-shadow: 0 12px 35px rgba(0, 35, 35, .13);
        }

        .access-label {
            display: inline-block;
            padding: 5px 11px;
            margin-bottom: 12px;
            border-radius: 20px;
            background: #e4f2f0;
            color: #075d60;
            font-size: 10px;
            font-weight: 700;
        }

        .login-card h3 {
            margin-bottom: 5px;
            color: #202c35;
            font-size: 23px;
            font-weight: 800;
        }

        .login-description {
            margin-bottom: 22px;
            color: #777f8d;
            font-size: 12px;
        }

        .form-label {
            margin-bottom: 6px;
            color: #26343d;
            font-size: 12px;
            font-weight: 700;
        }

        .login-card .input-group {
            margin-bottom: 16px;
        }

        .login-card .input-group-text {
            background: #ffffff;
            border-color: #d5e0e3;
            color: #71818b;
            font-size: 14px;
        }

        .login-card .form-control {
            min-height: 43px;
            border-color: #d5e0e3;
            border-left: 0;
            font-size: 12px;
            box-shadow: none;
        }

        .login-card .form-control:focus {
            border-color: #087779;
            box-shadow: 0 0 0 3px rgba(8, 119, 121, .10);
        }

        .password-toggle {
            border: 1px solid #d5e0e3;
            border-left: 0;
            background: #ffffff;
            color: #087779;
            font-size: 11px;
            font-weight: 700;
        }

        .password-toggle:hover {
            background: #f3f8f7;
            color: #005b5d;
        }

        .login-button {
            width: 100%;
            min-height: 44px;
            margin-top: 7px;
            border: none;
            border-radius: 6px;
            background: #087779;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            transition: background .2s ease;
        }

        .login-button:hover {
            background: #055f61;
            color: #ffffff;
        }

        .login-button:focus {
            box-shadow: 0 0 0 3px rgba(8, 119, 121, .2);
        }

        .security-note {
            margin-top: 17px;
            margin-bottom: 0;
            color: #9299a4;
            font-size: 10px;
            line-height: 1.6;
            text-align: center;
        }

        .government-footer {
            min-height: 40px;
            padding: 13px 6%;
            background: #001d1b;
            color: #d9e5e4;
            font-size: 11px;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .government-header {
                padding: 15px 20px;
                gap: 13px;
            }

            .seal-placeholder {
                width: 65px;
                height: 65px;
                font-size: 8px;
            }

            .header-text .republic {
                font-size: 12px;
            }

            .header-text .department {
                font-size: 11px;
            }

            .header-text h1 {
                font-size: 16px;
                letter-spacing: .7px;
            }

            .header-text .office {
                font-size: 11px;
            }

            .page-heading {
                padding: 12px 15px;
            }

            .page-heading h2 {
                font-size: 18px;
            }

            .login-section {
                min-height: 560px;
                justify-content: center;
                padding: 35px 15px;

                background-image:
                    linear-gradient(
                        rgba(237, 246, 245, .88),
                        rgba(237, 246, 245, .94)
                    ),
                    url("{{ asset('images/mgb-building.jpg') }}");
            }

            .login-card {
                max-width: 420px;
                margin: 0;
            }
        }

        @media (max-width: 420px) {
            .government-header {
                align-items: flex-start;
                padding: 14px 12px;
            }

            .seal-placeholder {
                width: 53px;
                height: 53px;
                font-size: 7px;
            }

            .header-text h1 {
                font-size: 13px;
            }

            .header-text .department,
            .header-text .office {
                font-size: 10px;
            }

            .login-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    {{-- GOVERNMENT HEADER --}}
    <header class="government-header">

        <div class="seal-placeholder">
            INSERT<br>
            OFFICIAL<br>
            SEAL
        </div>

        <div class="header-text">

            <div class="republic">
                Republic of the Philippines
            </div>

            <div class="department">
                Department of Environment and Natural Resources
            </div>

            <h1>MINES AND GEOSCIENCES BUREAU</h1>

            <div class="office">
                Regional Office No. X — Online Application Portal
            </div>

        </div>

    </header>

    {{-- PAGE TITLE --}}
    <div class="page-heading">
        <h2>Administrator Login</h2>
    </div>

    {{-- LOGIN SECTION --}}
    <main class="login-section">

        <div class="login-card">

            <span class="access-label">
                <i class="bi bi-shield-lock-fill me-1"></i>
                Admin access only
            </span>

            <h3>Sign in</h3>

            <p class="login-description">
                Use your authorized administrator account.
            </p>

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- LOGIN FORM --}}
            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-3">

                    <label for="email" class="form-label">
                        Username or email
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@example.com"
                            autocomplete="username"
                            required
                            autofocus
                        >

                    </div>

                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            class="btn password-toggle"
                            type="button"
                            id="togglePassword"
                        >
                            Show
                        </button>

                    </div>

                </div>

                {{-- LOGIN BUTTON --}}
                <button type="submit" class="login-button">
                    Log in
                    <i class="bi bi-arrow-right ms-1"></i>
                </button>

            </form>

            <p class="security-note">
                Unauthorized access is prohibited. Activity on this console is logged.
            </p>

        </div>

    </main>

    {{-- GOVERNMENT FOOTER --}}
    <footer class="government-footer">
        MGB X Online Application Portal · Data Privacy Act of 2012 (RA 10173)
    </footer>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {

        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.textContent = isPassword ? 'Hide' : 'Show';

    });
</script>

</body>
</html>
