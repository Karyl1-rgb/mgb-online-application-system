
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') - MGB Online Application Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>

@php
    $currentUser = auth()->user();

    $hasJobPostingAccess = $currentUser->hasPermissionTo('job-postings.view');
    $hasPositionAccess = $currentUser->hasPermissionTo('positions.manage');
    $hasQualificationAccess = $currentUser->hasPermissionTo('qualifications.manage');
    $hasRequirementAccess = $currentUser->hasPermissionTo('requirements.manage');
    $hasInterviewAccess = $currentUser->hasPermissionTo('interviews.view');
    $hasApplicationAccess = $currentUser->hasPermissionTo('applications.view');
    $hasApplicantAccess = $currentUser->hasPermissionTo('applicants.view');
    $hasReportAccess = $currentUser->hasPermissionTo('reports.view');
    $isSuperAdmin = $currentUser->isSuperAdmin();
    $hasAccountAccess = $currentUser->hasPermissionTo('admin-accounts.view');
    $hasProfileAccess = $currentUser->hasPermissionTo('profile.manage');

    $hasRecruitmentAccess = $hasJobPostingAccess
        || $hasPositionAccess
        || $hasQualificationAccess
        || $hasRequirementAccess;

    $hasSystemAccess = $hasAccountAccess || $hasProfileAccess;

    $jobPostingMenuActive = request()->routeIs(
        'admin.job-postings.*',
        'admin.positions.*',
        'admin.qualifications.*',
        'admin.requirements.*'
    );

    $systemMenuActive = request()->routeIs(
        'admin.accounts.*',
        'admin.profile.*'
    );

    $reportsMenuActive = request()->routeIs(
        'admin.reports.*',
        'admin.activity-logs.*'
    );
@endphp

<div class="admin-shell" id="adminShell">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="adminSidebar">

        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="bi bi-building"></i>
            </div>

            <div class="sidebar-brand-text">
                <strong>MGB REGIONAL OFFICE NO. X</strong>
                <small>ONLINE APPLICATION PORTAL</small>
            </div>

            <button type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    title="Collapse sidebar"
                    aria-label="Collapse sidebar">
                <i class="bi bi-chevron-left"></i>
            </button>
        </div>

        {{-- Sidebar identity --}}
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                {{ strtoupper(substr($currentUser->name, 0, 1)) }}
            </div>

            <div class="sidebar-user-info">
                <strong>{{ $currentUser->name }}</strong>
                <small>{{ $currentUser->email }}</small>
                <span class="sidebar-user-status">
                    <span class="status-dot"></span>
                    Administrator
                </span>
            </div>
        </div>

        {{-- NAVIGATION --}}
        <nav class="sidebar-menu">

            {{-- Overview --}}
            @if ($currentUser->hasPermissionTo('dashboard.view'))
                <div class="sidebar-section-label">OVERVIEW</div>

                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   title="Dashboard">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            @endif

            {{-- Application Management --}}
            @if ($hasApplicationAccess || $hasApplicantAccess || $hasInterviewAccess)
                <div class="sidebar-section-label">APPLICATION MANAGEMENT</div>
            @endif

            @if ($hasApplicationAccess)
                <a href="{{ route('admin.applications.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}"
                   title="Applications">
                    <i class="bi bi-file-earmark-text-fill"></i>
                    <span>Applications</span>
                </a>
            @endif

            @if ($hasApplicantAccess)
                <a href="{{ route('admin.applicants.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.applicants.*') ? 'active' : '' }}"
                   title="Applicants">
                    <i class="bi bi-people-fill"></i>
                    <span>Applicants</span>
                </a>
            @endif

            @if ($hasInterviewAccess)
                <a href="{{ route('admin.interviews.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.interviews.*') ? 'active' : '' }}"
                   title="Interview Management">
                    <i class="bi bi-calendar2-check-fill"></i>
                    <span>Interview Management</span>
                </a>
            @endif

            {{-- Recruitment --}}
            @if ($hasRecruitmentAccess)
                <div class="sidebar-section-label">RECRUITMENT</div>

                <button type="button"
                        class="sidebar-link sidebar-dropdown {{ $jobPostingMenuActive ? 'active' : '' }}"
                        data-menu-toggle="recruitmentSubmenu"
                        aria-expanded="{{ $jobPostingMenuActive ? 'true' : 'false' }}"
                        title="Recruitment">
                    <i class="bi bi-briefcase-fill"></i>
                    <span>Recruitment</span>
                    <i class="bi bi-chevron-down dropdown-arrow"></i>
                </button>

                <div class="sidebar-submenu {{ $jobPostingMenuActive ? 'show' : '' }}"
                     id="recruitmentSubmenu">

                    @if ($hasJobPostingAccess)
                        <a href="{{ route('admin.job-postings.index') }}"
                           class="{{ request()->routeIs('admin.job-postings.*') ? 'active' : '' }}">
                            <i class="bi bi-megaphone"></i>
                            <span>Job Postings</span>
                        </a>
                    @endif

                    @if ($hasPositionAccess)
                        <a href="{{ route('admin.positions.index') }}"
                           class="{{ request()->routeIs('admin.positions.*') ? 'active' : '' }}">
                            <i class="bi bi-person-vcard"></i>
                            <span>Positions</span>
                        </a>
                    @endif

                    @if ($hasQualificationAccess)
                        <a href="{{ route('admin.qualifications.index') }}"
                           class="{{ request()->routeIs('admin.qualifications.*') ? 'active' : '' }}">
                            <i class="bi bi-mortarboard"></i>
                            <span>Qualifications</span>
                        </a>
                    @endif

                    @if ($hasRequirementAccess)
                        <a href="{{ route('admin.requirements.index') }}"
                           class="{{ request()->routeIs('admin.requirements.*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check"></i>
                            <span>Requirements</span>
                        </a>
                    @endif
                </div>
            @endif

            {{-- Reports --}}
            @if ($hasReportAccess || $isSuperAdmin)
                <div class="sidebar-section-label">REPORTS</div>

                <button type="button"
                        class="sidebar-link sidebar-dropdown {{ $reportsMenuActive ? 'active' : '' }}"
                        data-menu-toggle="reportsSubmenu"
                        aria-expanded="{{ $reportsMenuActive ? 'true' : 'false' }}"
                        title="Reports">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Reports</span>
                    <i class="bi bi-chevron-down dropdown-arrow"></i>
                </button>

                <div class="sidebar-submenu {{ $reportsMenuActive ? 'show' : '' }}"
                     id="reportsSubmenu">
                    @if ($hasReportAccess)
                        <a href="{{ route('admin.reports.index') }}"
                           class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Reports</span>
                        </a>
                    @endif

                    @if ($isSuperAdmin)
                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="{{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Activity Logs</span>
                        </a>
                    @endif
                </div>
            @endif

            {{-- System Management --}}
            @if ($hasSystemAccess)
                <div class="sidebar-section-label">SYSTEM MANAGEMENT</div>

                <button type="button"
                        class="sidebar-link sidebar-dropdown {{ $systemMenuActive ? 'active' : '' }}"
                        data-menu-toggle="systemSubmenu"
                        aria-expanded="{{ $systemMenuActive ? 'true' : 'false' }}"
                        title="Account Settings">
                    <i class="bi bi-gear-fill"></i>
                    <span>Account Settings</span>
                    <i class="bi bi-chevron-down dropdown-arrow"></i>
                </button>

                <div class="sidebar-submenu {{ $systemMenuActive ? 'show' : '' }}"
                     id="systemSubmenu">

                    @if ($hasAccountAccess)
                        <a href="{{ route('admin.accounts.index') }}"
                           class="{{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Admin Accounts</span>
                        </a>
                    @endif

                    @if ($hasProfileAccess)
                        <a href="{{ route('admin.profile.index') }}"
                           class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                            <i class="bi bi-person-gear"></i>
                            <span>My Profile</span>
                        </a>
                    @endif
                </div>
            @endif

        </nav>

        {{-- Sidebar footer --}}
        <div class="sidebar-bottom">
            <div class="sidebar-bottom-divider"></div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Log out</span>
                </button>
            </form>

            <div class="sidebar-footer-text">
                MGB Regional Office No. X
                <br>
                © {{ date('Y') }} All Rights Reserved
            </div>
        </div>

    </aside>

    {{-- MOBILE SIDEBAR OVERLAY --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- MAIN PANEL --}}
    <div class="admin-main">

        {{-- TOP NAVIGATION --}}
        <header class="admin-topbar">

            <div class="topbar-left">
                <button type="button"
                        class="topbar-menu-button"
                        id="topbarMenuButton"
                        aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>

                <div class="topbar-heading">
                    <h1>@yield('page-heading', 'ADMIN DASHBOARD')</h1>
                    <p>Welcome back, {{ $currentUser->name }}!</p>
                </div>
            </div>

            <div class="topbar-right">

                <div class="topbar-profile dropdown">
                    <button type="button"
                            class="profile-dropdown-button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                        <div class="topbar-avatar">
                            {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                        </div>

                        <div class="topbar-profile-info">
                            <strong>{{ $currentUser->name }}</strong>
                            <small>Administrator</small>
                        </div>

                        <i class="bi bi-chevron-down profile-arrow"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end profile-menu">
                        <li>
                            <div class="profile-menu-heading">
                                <strong>{{ $currentUser->name }}</strong>
                                <small>{{ $currentUser->email }}</small>
                            </div>
                        </li>

                        @if ($hasProfileAccess)
                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('admin.profile.index') }}">
                                    <i class="bi bi-person-circle me-2"></i>
                                    My Profile
                                </a>
                            </li>
                        @endif

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Log out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <main class="main-content">
            @yield('content')
        </main>

        <footer class="government-footer">
            MGB X Online Application Portal
            <span class="footer-separator">|</span>
            Data Privacy Act of 2012 (RA 10173)
        </footer>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const shell = document.getElementById('adminShell');
    const sidebar = document.getElementById('adminSidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const topbarMenuButton = document.getElementById('topbarMenuButton');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    // Restore desktop sidebar preference
    if (window.innerWidth > 768 && localStorage.getItem('mgbSidebarCollapsed') === 'true') {
        shell.classList.add('sidebar-collapsed');
    }

    // Desktop sidebar collapse
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            shell.classList.toggle('sidebar-collapsed');

            localStorage.setItem(
                'mgbSidebarCollapsed',
                shell.classList.contains('sidebar-collapsed')
            );
        });
    }

    // Mobile sidebar
    if (topbarMenuButton) {
        topbarMenuButton.addEventListener('click', function () {
            shell.classList.toggle('mobile-sidebar-open');
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function () {
            shell.classList.remove('mobile-sidebar-open');
        });
    }

    // Close mobile sidebar after navigation
    sidebar.querySelectorAll('.sidebar-link:not(.sidebar-dropdown), .sidebar-submenu a')
        .forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    shell.classList.remove('mobile-sidebar-open');
                }
            });
        });

    // Expandable sidebar groups
    document.querySelectorAll('[data-menu-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (shell.classList.contains('sidebar-collapsed') && window.innerWidth > 768) {
                shell.classList.remove('sidebar-collapsed');
                localStorage.setItem('mgbSidebarCollapsed', 'false');
            }

            const menuId = this.getAttribute('data-menu-toggle');
            const submenu = document.getElementById(menuId);

            if (!submenu) return;

            submenu.classList.toggle('show');

            const isExpanded = submenu.classList.contains('show');
            this.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
        });
    });

    // Reset mobile state when returning to desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            shell.classList.remove('mobile-sidebar-open');
        }
    });

});
</script>

</body>
</html>
