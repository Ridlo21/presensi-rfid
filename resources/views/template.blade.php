<!doctype html>
<html lang="en">

<!-- Mirrored from geeksui.codescandy.com/geeks/pages/dashboard/admin-dashboard.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 25 Nov 2024 16:13:04 GMT -->

<head>
    <link rel="stylesheet" href="{{ asset('assets') }}/libs/flatpickr/dist/flatpickr.min.css" />
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="author" content="Codescandy" />

    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon"
        href="https://geeksui.codescandy.com/geeks/assets/images/favicon/favicon.ico" />

    <!-- darkmode js -->
    <script src="{{ asset('assets') }}/js/vendors/darkMode.js"></script>

    <!-- Libs CSS -->
    <link href="{{ asset('assets') }}/fonts/feather/feather.css" rel="stylesheet" />
    <link href="{{ asset('assets') }}/libs/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="{{ asset('assets') }}/libs/simplebar/dist/simplebar.min.css" rel="stylesheet" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/css/theme.min.css">
    <link rel="canonical" href="admin-dashboard.html" />
    <title>Dashboard | Geeks - Bootstrap 5 Admin Dashboard Template</title>
</head>

<body>
    <!-- Wrapper -->
    <div id="db-wrapper">
        <!-- navbar vertical -->
        <!-- Sidebar -->
        <nav class="navbar-vertical navbar">
            <div class="vh-100" data-simplebar>
                <!-- Brand logo -->
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <img src="{{ asset('assets') }}/images/brand/logo/logo-inverse.svg" alt="Geeks" />
                </a>
                <!-- Navbar nav -->
                <ul class="navbar-nav flex-column" id="sideNavbar">
                    <li class="nav-item">
                        <a class="nav-link  {{ request()->segment(1) == '' ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            <i class="nav-icon fe fe-home me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  {{ request()->segment(1) == 'karyawan' || request()->segment(1) == 'karyawanAdd' ? 'active' : '' }}"
                            href="{{ route('karyawan') }}">
                            <i class="nav-icon fe fe-users me-2"></i>
                            Entry Karyawan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  {{ request()->segment(1) == 'absen' ? 'active' : '' }}"
                            href="{{ route('absen') }}">
                            <i class="nav-icon fe fe-file-text me-2"></i>
                            Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  {{ request()->segment(1) == 'rekapitulasi' ? 'active' : '' }}"
                            href="{{ route('rekapitulasi') }}">
                            <i class="nav-icon fe fe-activity me-2"></i>
                            Rekapitulasi
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main id="page-content">
            <div class="header">
                <!-- navbar -->
                <nav class="navbar-default navbar navbar-expand-lg">
                    <a id="nav-toggle" href="#">
                        <i class="fe fe-menu"></i>
                    </a>
                    <!--Navbar nav -->
                    <div class="ms-auto d-flex">
                        <div class="dropdown">
                            <button class="btn btn-light btn-icon rounded-circle d-flex align-items-center"
                                type="button" aria-expanded="false" data-bs-toggle="dropdown"
                                aria-label="Toggle theme (auto)">
                                <i class="bi theme-icon-active"></i>
                                <span class="visually-hidden bs-theme-text">Toggle theme</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bs-theme-text">
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center"
                                        data-bs-theme-value="light" aria-pressed="false">
                                        <i class="bi theme-icon bi-sun-fill"></i>
                                        <span class="ms-2">Light</span>
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center"
                                        data-bs-theme-value="dark" aria-pressed="false">
                                        <i class="bi theme-icon bi-moon-stars-fill"></i>
                                        <span class="ms-2">Dark</span>
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center active"
                                        data-bs-theme-value="auto" aria-pressed="true">
                                        <i class="bi theme-icon bi-circle-half"></i>
                                        <span class="ms-2">Auto</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <ul class="navbar-nav navbar-right-wrap ms-2 d-flex nav-top-wrap">
                            <!-- List -->
                            <li class="dropdown ms-2">
                                <a class="rounded-circle" href="#" role="button" id="dropdownUser"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="avatar avatar-md avatar-indicators avatar-online">
                                        <img alt="avatar" src="{{ asset('assets') }}/images/avatar/user-3296.png"
                                            class="rounded-circle" />
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                                    <div class="dropdown-item">
                                        <div class="d-flex">
                                            <div class="avatar avatar-md avatar-indicators avatar-online">
                                                <img alt="avatar"
                                                    src="{{ asset('assets') }}/images/avatar/user-3296.png"
                                                    class="rounded-circle" />
                                            </div>
                                            <div class="ms-3 lh-1">
                                                <h5 class="mb-1">{{ $user->name }}</h5>
                                                <p class="mb-0">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <span class="badge-dot bg-success me-2"></span>
                                                Online
                                            </a>
                                        </li>
                                        {{-- <li>
                                            <a class="dropdown-item"
                                                href="https://geeksui.codescandy.com/geeks/pages/profile-edit.html">
                                                <i class="fe fe-user me-2"></i>
                                                Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                                href="https://geeksui.codescandy.com/geeks/pages/student-subscriptions.html">
                                                <i class="fe fe-star me-2"></i>
                                                Subscription
                                            </a>
                                        </li> --}}
                                        {{-- <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="fe fe-settings me-2"></i>
                                                Settings
                                            </a>
                                        </li> --}}
                                    </ul>
                                    <div class="dropdown-divider"></div>
                                    <ul class="list-unstyled">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('logout') }}">
                                                <i class="fe fe-power me-2"></i>
                                                Sign Out
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>

            <!-- Page Header -->
            <!-- Container fluid -->
            @yield('konten')
        </main>
    </div>

    <!-- Script -->

    <!-- Libs JS -->
    <script src="{{ asset('assets') }}/libs/%40popperjs/core/dist/umd/popper.min.js"></script>
    <script src="{{ asset('assets') }}/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets') }}/libs/simplebar/dist/simplebar.min.js"></script>
    <script src="{{ asset('assets') }}/jquery/jquery-3.7.1.min.js"></script>
    <!-- Theme JS -->
    <script src="{{ asset('assets') }}/js/theme.min.js"></script>

    <script src="{{ asset('assets') }}/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="{{ asset('assets') }}/js/vendors/chart.js"></script>
    <script src="{{ asset('assets') }}/libs/flatpickr/dist/flatpickr.min.js"></script>
    <script src="{{ asset('assets') }}/js/vendors/flatpickr.js"></script>
</body>

<!-- Mirrored from geeksui.codescandy.com/geeks/pages/dashboard/admin-dashboard.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 25 Nov 2024 16:13:07 GMT -->

</html>
