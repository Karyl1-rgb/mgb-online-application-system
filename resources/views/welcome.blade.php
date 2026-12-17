
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MGB Online Application Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --mgb-dark: #003b36;
            --mgb-teal: #08766f;
            --mgb-light: #eaf2f1;
            --mgb-navy: #172d46;
            --mgb-white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f7f9f8;
            color: var(--mgb-navy);
        }

        /* Government Header */
        .government-header {
            background: linear-gradient(110deg, var(--mgb-dark), var(--mgb-teal));
            color: white;
            padding: 15px 0;
            border-bottom: 7px solid var(--mgb-dark);
        }

        .government-brand {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .government-seal {
            width: 76px;
            height: 76px;
            min-width: 76px;
            border: 3px dashed white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            background: white;
            color: var(--mgb-dark);
        }

        .government-text .republic {
            font-family: Georgia, serif;
            font-size: 17px;
        }

        .government-text .department {
            font-size: 14px;
        }

        .government-text .bureau {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .government-text .office {
            font-size: 13px;
        }

        /* Navigation */
        .main-navigation {
            background: var(--mgb-dark);
        }

        .main-navigation .nav-link {
            color: white;
            font-size: 14px;
            font-weight: 600;
            padding: 16px 18px !important;
        }

        .main-navigation .nav-link:hover {
            background: var(--mgb-teal);
            color: white;
        }

        .navbar-toggler {
            border-color: rgba(255,255,255,.5);
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        /* Hero */
        .hero-section {
            background:
                linear-gradient(90deg, rgba(0,59,54,.96), rgba(8,118,111,.86));
            color: white;
            padding: 90px 0;
        }

        .hero-content {
            max-width: 760px;
        }

        .hero-label {
            display: inline-block;
            padding: 7px 15px;
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .hero-section h1 {
            font-size: clamp(32px, 5vw, 48px);
            line-height: 1.2;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero-section p {
            font-size: 17px;
            line-height: 1.8;
            color: #e4f0ee;
            max-width: 680px;
        }

        .btn-mgb {
            background: white;
            color: var(--mgb-dark);
            font-weight: 700;
            padding: 13px 24px;
            border-radius: 5px;
            border: 2px solid white;
        }

        .btn-mgb:hover {
            background: var(--mgb-light);
            border-color: var(--mgb-light);
            color: var(--mgb-dark);
        }

        .btn-outline-mgb {
            color: white;
            border: 2px solid white;
            font-weight: 700;
            padding: 13px 24px;
            border-radius: 5px;
        }

        .btn-outline-mgb:hover {
            background: white;
            color: var(--mgb-dark);
        }

        /* Information Section */
        .section-label {
            color: var(--mgb-teal);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .section-heading {
            color: var(--mgb-dark);
            font-weight: 800;
        }

        .info-card {
            background: white;
            border: 1px solid #e2e9e7;
            border-radius: 9px;
            padding: 28px;
            height: 100%;
            transition: .2s ease;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,59,54,.09);
        }

        .info-icon {
            width: 52px;
            height: 52px;
            border-radius: 9px;
            background: var(--mgb-light);
            color: var(--mgb-teal);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 18px;
        }

        .info-card h5 {
            color: var(--mgb-dark);
            font-weight: 700;
        }

        .info-card p {
            color: #66736f;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* Application Steps */
        .steps-section {
            background: var(--mgb-light);
        }

        .step-number {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--mgb-teal);
            color: white;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .step-card h6 {
            font-weight: 700;
            color: var(--mgb-dark);
        }

        .step-card p {
            font-size: 14px;
            color: #66736f;
        }

        /* Footer */
        .site-footer {
            background: var(--mgb-dark);
            color: white;
            padding: 30px 0 18px;
        }

        .site-footer p {
            font-size: 13px;
            color: #d5e5e2;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.18);
            padding-top: 15px;
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #d5e5e2;
        }

        @media (max-width: 576px) {
            .government-seal {
                width: 58px;
                height: 58px;
                min-width: 58px;
                font-size: 9px;
            }

            .government-brand {
                gap: 10px;
            }

            .government-text .republic {
                font-size: 13px;
            }

            .government-text .department {
                font-size: 11px;
            }

            .government-text .bureau {
                font-size: 15px;
            }

            .government-text .office {
                font-size: 10px;
            }

            .hero-section {
                padding: 65px 0;
            }

            .hero-section p {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- GOVERNMENT HEADER -->
    <header class="government-header">
        <div class="container">
            <div class="government-brand">

                <div class="government-seal">
                    INSERT<br>OFFICIAL<br>SEAL
                </div>

                <div class="government-text">
                    <div class="republic">Republic of the Philippines</div>
                    <div class="department">
                        Department of Environment and Natural Resources
                    </div>
                    <div class="bureau">MINES AND GEOSCIENCES BUREAU</div>
                    <div class="office">
                        Regional Office No. X — Online Application Portal
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg main-navigation">
        <div class="container">

            <a class="navbar-brand text-white fw-bold d-lg-none"
               href="{{ url('/') }}">
                MGB ONLINE PORTAL
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            <i class="bi bi-house-door me-1"></i> Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('public.job-postings.index') }}">
                            <i class="bi bi-briefcase me-1"></i> Job Opportunities
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('public.applications.track') }}">
                            <i class="bi bi-search me-1"></i> Track Application
                        </a>
                    </li>

                </ul>

                <a href="{{ route('public.job-postings.index') }}"
                   class="btn btn-light btn-sm fw-bold px-3">
                    Apply Now <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">

                <span class="hero-label">
                    Mines and Geosciences Bureau — Regional Office X
                </span>

                <h1>
                    Build Your Career<br>
                    With Public Service
                </h1>

                <p>
                    Welcome to the MGB Regional Office X Online Application
                    Portal. Explore available career opportunities and submit
                    your application through our online recruitment system.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a href="{{ route('public.job-postings.index') }}"
                       class="btn btn-mgb">
                        <i class="bi bi-briefcase me-2"></i>
                        View Job Opportunities
                    </a>

                    <a href="{{ route('public.applications.track') }}"
                       class="btn btn-outline-mgb">
                        <i class="bi bi-search me-2"></i>
                        Track My Application
                    </a>

                </div>

            </div>
        </div>
    </section>

    <!-- PORTAL INFORMATION -->
    <section class="py-5">
        <div class="container">

            <div class="text-center mb-5">
                <span class="section-label">Online Recruitment Portal</span>
                <h2 class="section-heading mt-2">
                    Your Application, Made Easier
                </h2>
                <p class="text-muted mx-auto" style="max-width: 650px;">
                    Access recruitment opportunities and manage your
                    application through one convenient online portal.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="bi bi-megaphone"></i>
                        </div>

                        <h5>Job Announcements</h5>

                        <p>
                            Browse available positions, qualifications,
                            documentary requirements, and application deadlines.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>

                        <h5>Online Application</h5>

                        <p>
                            Submit your personal information and upload the
                            documents required for your selected position.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <h5>Application Tracking</h5>

                        <p>
                            Use your tracking number and email address to
                            check your application status and view messages.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- HOW TO APPLY -->
    <section class="steps-section py-5">
        <div class="container">

            <div class="text-center mb-5">
                <span class="section-label">Application Guide</span>
                <h2 class="section-heading mt-2">
                    How to Apply
                </h2>
                <p class="text-muted">
                    Follow these simple steps to submit your application.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h6>Explore Vacancies</h6>
                        <p>
                            Browse the available job announcements and
                            choose your preferred position.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h6>Complete Your Details</h6>
                        <p>
                            Provide your personal information and
                            educational background.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h6>Submit Documents</h6>
                        <p>
                            Upload the documentary requirements
                            specified for the position.
                        </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h6>Track Your Application</h6>
                        <p>
                            Keep your tracking number and use it
                            to monitor your application.
                        </p>
                    </div>
                </div>

            </div>

            <div class="text-center mt-4">
                <a href="{{ route('public.job-postings.index') }}"
                   class="btn btn-success px-4 py-3"
                   style="background: var(--mgb-teal); border-color: var(--mgb-teal);">
                    Explore Job Opportunities
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container">

            <div class="row g-4">

                <div class="col-md-7">
                    <h6 class="fw-bold">
                        MINES AND GEOSCIENCES BUREAU
                    </h6>

                    <p class="mb-1">
                        Department of Environment and Natural Resources
                    </p>

                    <p class="mb-0">
                        Regional Office No. X
                    </p>
                </div>

                <div class="col-md-5">
                    <h6 class="fw-bold">Online Application Portal</h6>

                    <p class="mb-1">
                        Providing an accessible and convenient
                        recruitment application process.
                    </p>

                    <p class="mb-0">
                        <i class="bi bi-shield-check me-1"></i>
                        Your information is handled in accordance
                        with applicable data privacy policies.
                    </p>
                </div>

            </div>

            <div class="footer-bottom">
                MGB Regional Office X Online Application Portal
                &copy; {{ date('Y') }}. All Rights Reserved.
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
