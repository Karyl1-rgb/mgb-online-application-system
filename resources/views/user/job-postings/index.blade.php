
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Career Opportunities | MGB Online Application Portal</title>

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
            background: #f7f9f8;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--mgb-navy);
        }

        /* GOVERNMENT HEADER */
        .government-header {
            background: linear-gradient(110deg, var(--mgb-dark), var(--mgb-teal));
            color: white;
            padding: 17px 0;
            border-bottom: 7px solid var(--mgb-dark);
        }

        .government-brand {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .government-seal {
            width: 75px;
            height: 75px;
            min-width: 75px;
            border: 3px dashed white;
            border-radius: 50%;
            background: white;
            color: var(--mgb-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 12px;
            font-weight: 800;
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

        /* NAVIGATION */
        .main-navigation {
            background: var(--mgb-dark);
            padding: 0;
        }

        .main-navigation .nav-link {
            color: white;
            font-size: 14px;
            font-weight: 600;
            padding: 17px 18px;
            transition: .2s ease;
        }

        .main-navigation .nav-link:hover,
        .main-navigation .nav-link.active {
            background: var(--mgb-teal);
            color: white;
        }

        .main-navigation .navbar-toggler {
            border-color: rgba(255,255,255,.5);
        }

        .main-navigation .navbar-toggler-icon {
            filter: invert(1);
        }

        .btn-track {
            background: white;
            color: var(--mgb-dark);
            border: 1px solid white;
            border-radius: 5px;
            font-weight: 700;
            padding: 9px 16px;
        }

        .btn-track:hover {
            background: var(--mgb-light);
            color: var(--mgb-dark);
            border-color: var(--mgb-light);
        }

        /* HERO SECTION */
        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, var(--mgb-dark), var(--mgb-teal));
            color: white;
            padding: 75px 20px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border: 45px solid rgba(255,255,255,.06);
            border-radius: 50%;
            right: -100px;
            top: -120px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 850px;
            margin: auto;
            text-align: center;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.35);
            color: white;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(30px, 5vw, 46px);
            font-weight: 800;
            margin-bottom: 17px;
        }

        .hero p {
            color: #e4f0ee;
            max-width: 680px;
            margin: auto;
            font-size: 16px;
            line-height: 1.8;
        }

        /* JOB LISTING SECTION */
        .jobs-section {
            padding: 55px 0 65px;
        }

        .section-label {
            color: var(--mgb-teal);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .section-title {
            color: var(--mgb-dark);
            font-size: 29px;
            font-weight: 800;
            margin-top: 7px;
        }

        .section-description {
            color: #687873;
            font-size: 14px;
        }

        .job-count {
            background: var(--mgb-light);
            color: var(--mgb-dark);
            padding: 9px 15px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
        }

        /* JOB CARDS */
        .job-card {
            background: white;
            border: 1px solid #e2eae7;
            border-radius: 10px;
            height: 100%;
            overflow: hidden;
            transition: .2s ease;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0,59,54,.10) !important;
            border-color: #b8d5ce;
        }

        .job-card-top {
            height: 5px;
            background: var(--mgb-teal);
        }

        .job-card-body {
            padding: 25px;
        }

        .hiring-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e1f2e9;
            color: #176b43;
            border-radius: 5px;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 700;
        }

        .vacancy-count {
            font-size: 12px;
            color: #66736f;
            font-weight: 600;
        }

        .job-title {
            color: var(--mgb-dark);
            font-size: 20px;
            font-weight: 800;
            line-height: 1.4;
            margin-top: 18px;
            margin-bottom: 8px;
        }

        .job-position {
            color: var(--mgb-teal);
            font-size: 14px;
            font-weight: 600;
        }

        .job-divider {
            border-color: #e5ece9;
            margin: 18px 0;
        }

        .job-info {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            color: #64736e;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .job-info i {
            color: var(--mgb-teal);
            font-size: 16px;
            width: 17px;
        }

        .btn-view {
            background: var(--mgb-dark);
            color: white;
            border: 1px solid var(--mgb-dark);
            border-radius: 5px;
            padding: 11px 16px;
            font-size: 14px;
            font-weight: 700;
            transition: .2s ease;
        }

        .btn-view:hover {
            background: var(--mgb-teal);
            border-color: var(--mgb-teal);
            color: white;
        }

        /* EMPTY STATE */
        .empty-state {
            background: white;
            border: 1px solid #e2eae7;
            border-radius: 10px;
            padding: 65px 25px;
            text-align: center;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            background: var(--mgb-light);
            color: var(--mgb-teal);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }

        .empty-state h4 {
            color: var(--mgb-dark);
            font-weight: 800;
        }

        .empty-state p {
            color: #687873;
            font-size: 14px;
            max-width: 500px;
            margin: 10px auto 0;
        }

        /* PAGINATION */
        .pagination {
            gap: 5px;
        }

        .pagination .page-link {
            color: var(--mgb-dark);
            border: 1px solid #dce7e3;
            border-radius: 5px !important;
        }

        .pagination .active .page-link {
            background: var(--mgb-dark);
            border-color: var(--mgb-dark);
            color: white;
        }

        /* FOOTER */
        .site-footer {
            background: var(--mgb-dark);
            color: white;
            padding: 35px 0 18px;
        }

        .footer-title {
            font-weight: 800;
            font-size: 15px;
        }

        .footer-text {
            color: #d5e5e2;
            font-size: 13px;
            line-height: 1.8;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.17);
            margin-top: 23px;
            padding-top: 16px;
            text-align: center;
            color: #d5e5e2;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 576px) {
            .government-brand {
                gap: 10px;
            }

            .government-seal {
                width: 57px;
                height: 57px;
                min-width: 57px;
                font-size: 9px;
            }

            .government-text .republic {
                font-size: 13px;
            }

            .government-text .department {
                font-size: 10px;
            }

            .government-text .bureau {
                font-size: 14px;
                letter-spacing: .3px;
            }

            .government-text .office {
                font-size: 10px;
            }

            .hero {
                padding: 60px 15px;
            }

            .section-title {
                font-size: 24px;
            }

            .job-card-body {
                padding: 21px;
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
               href="{{ route('public.job-postings.index') }}">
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
                        <a class="nav-link active"
                           href="{{ route('public.job-postings.index') }}">
                            <i class="bi bi-house-door me-1"></i>
                            Careers
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('public.applications.track') }}">
                            <i class="bi bi-search me-1"></i>
                            Track Application
                        </a>
                    </li>

                </ul>

                <a href="{{ route('public.applications.track') }}"
                   class="btn btn-track btn-sm">
                    <i class="bi bi-clipboard-check me-1"></i>
                    Track My Application
                </a>

            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">

                <span class="hero-label">
                    <i class="bi bi-building me-1"></i>
                    MINES AND GEOSCIENCES BUREAU — REGIONAL OFFICE X
                </span>

                <h1>Find Your Next Opportunity</h1>

                <p>
                    Explore available career opportunities and take the next
                    step in your professional journey with the Mines and
                    Geosciences Bureau — Regional Office X.
                </p>

                <a href="#available-jobs"
                   class="btn btn-light fw-bold px-4 py-2 mt-4"
                   style="color: var(--mgb-dark);">
                    Explore Job Openings
                    <i class="bi bi-arrow-down ms-1"></i>
                </a>

            </div>
        </div>
    </section>

    <!-- JOB LISTINGS -->
    <main class="jobs-section" id="available-jobs">
        <div class="container">

            <div class="d-flex flex-wrap justify-content-between
                        align-items-end gap-3 mb-4">

                <div>
                    <span class="section-label">Career Opportunities</span>

                    <h2 class="section-title">
                        Available Job Opportunities
                    </h2>

                    <p class="section-description mb-0">
                        Browse our currently open hiring announcements.
                    </p>
                </div>

                @if($jobPostings->count() > 0)
                    <div class="job-count">
                        <i class="bi bi-briefcase me-1"></i>
                        {{ $jobPostings->total() }}
                        {{ $jobPostings->total() == 1 ? 'Opening' : 'Openings' }}
                    </div>
                @endif

            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if($jobPostings->count() > 0)

                <div class="row g-4">

                    @foreach($jobPostings as $job)

                        <div class="col-md-6 col-lg-4">

                            <div class="job-card shadow-sm">

                                <div class="job-card-top"></div>

                                <div class="job-card-body">

                                    <div class="d-flex justify-content-between
                                                align-items-center gap-2">

                                        <span class="hiring-badge">
                                            <i class="bi bi-circle-fill"
                                               style="font-size: 7px;"></i>
                                            Now Hiring
                                        </span>

                                        <span class="vacancy-count">
                                            {{ $job->number_of_vacancies }}
                                            {{ $job->number_of_vacancies == 1
                                                ? 'Vacancy'
                                                : 'Vacancies' }}
                                        </span>

                                    </div>

                                    <h5 class="job-title">
                                        {{ $job->title }}
                                    </h5>

                                    <div class="job-position">
                                        <i class="bi bi-briefcase me-1"></i>
                                        {{ $job->position->title ?? 'Position not specified' }}
                                    </div>

                                    <hr class="job-divider">

                                    <div class="job-info">
                                        <i class="bi bi-geo-alt"></i>
                                        <span>
                                            {{ $job->place_of_assignment }}
                                        </span>
                                    </div>

                                    <div class="job-info">
                                        <i class="bi bi-clock"></i>
                                        <span>
                                            {{ $job->employment_type ?? 'Not specified' }}
                                        </span>
                                    </div>

                                    <div class="job-info mb-4">
                                        <i class="bi bi-calendar-event"></i>
                                        <span>
                                            Application Deadline:
                                            {{ $job->application_deadline->format('F d, Y') }}
                                        </span>
                                    </div>

                                    <a href="{{ route('public.job-postings.show', $job->slug) }}"
                                       class="btn btn-view w-100">
                                        View Job Details
                                        <i class="bi bi-arrow-right ms-1"></i>
                                    </a>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <!-- PAGINATION -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $jobPostings->links() }}
                </div>

            @else

                <!-- NO AVAILABLE JOBS -->
                <div class="empty-state shadow-sm">

                    <div class="empty-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>

                    <h4>No Available Job Openings</h4>

                    <p>
                        There are currently no published hiring announcements.
                        Please check again later for new career opportunities
                        with MGB Regional Office X.
                    </p>

                </div>

            @endif

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container">

            <div class="row g-4">

                <div class="col-md-7">
                    <div class="footer-title">
                        MINES AND GEOSCIENCES BUREAU
                    </div>

                    <p class="footer-text mb-0">
                        Department of Environment and Natural Resources<br>
                        Regional Office No. X
                    </p>
                </div>

                <div class="col-md-5">
                    <div class="footer-title">
                        ONLINE APPLICATION PORTAL
                    </div>

                    <p class="footer-text mb-0">
                        Providing an accessible and convenient
                        recruitment application process.
                    </p>
                </div>

            </div>

            <div class="footer-bottom">
                MGB Regional Office X Online Application Portal
                &copy; {{ date('Y') }}. All Rights Reserved.
                <br>
                Data Privacy Act of 2012 (RA 10173)
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
