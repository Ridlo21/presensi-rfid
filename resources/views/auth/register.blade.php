<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets') }}/images/favicon/favicon.ico" />

    <!-- darkmode js -->
    <script src="{{ asset('assets') }}/js/vendors/darkMode.js"></script>

    <!-- Libs CSS -->
    <link href="{{ asset('assets') }}/fonts/feather/feather.css" rel="stylesheet" />
    <link href="{{ asset('assets') }}/libs/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="{{ asset('assets') }}/libs/simplebar/dist/simplebar.min.css" rel="stylesheet" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('assets') }}/css/theme.min.css">

    <link rel="canonical" href="https://geeksui.codescandy.com/geeks/pages/sign-up.html" />

    <script src="{{ asset('assets') }}/libs/@popperjs/core/dist/umd/popper.min.js"></script>
    <script src="{{ asset('assets') }}/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets') }}/libs/simplebar/dist/simplebar.min.js"></script>
    <title>Sign up | Geeks - Bootstrap 5 Template</title>
</head>

<body>
    <!-- Page content -->
    <main>
        <section class="container d-flex flex-column vh-100">
            <div class="row align-items-center justify-content-center g-0 h-lg-100 py-8">
                <div class="col-lg-5 col-md-8 py-8 py-xl-0">
                    <!-- Card -->
                    <div class="card shadow">
                        <!-- Card body -->
                        <div class="card-body p-6 d-flex flex-column gap-4">
                            <div>
                                <a href="../index.html"><img src="{{ asset('assets') }}/images/brand/logo/logo-icon.svg"
                                        class="mb-3" alt="logo" /></a>
                                <div class="d-flex flex-column gap-1">
                                    <h1 class="mb-0 fw-bold">Sign up</h1>
                                    <span>
                                        Already have an account?
                                        <a href="{{ route('login') }}" class="ms-1">Sign in</a>
                                    </span>
                                </div>
                            </div>
                            <!-- Form -->
                            <form action="/registeruser" method="post" class="needs-validation" novalidate>
                                @csrf
                                <!-- Username -->
                                <div class="mb-2">
                                    <label for="signUpName" class="form-label">Username</label>
                                    <input type="text" id="signUpName" class="form-control" name="name"
                                        placeholder="Name" required />
                                    <div class="invalid-feedback">Please enter valid username.</div>
                                </div>
                                <!-- Email -->
                                <div class="mb-2">
                                    <label for="signUpEmail" class="form-label">Email</label>
                                    <input type="email" id="signUpEmail" class="form-control" name="email"
                                        placeholder="Email address here" required />
                                    <div class="invalid-feedback">Please enter valid Email.</div>
                                </div>
                                <!-- Password -->
                                <div class="mb-2">
                                    <label for="signUpPassword" class="form-label">Password</label>
                                    <input type="password" id="signUpPassword" class="form-control" name="password"
                                        placeholder="**************" required />
                                    <div class="invalid-feedback">Please enter valid password.</div>
                                </div>
                                <!-- Checkbox -->
                                <div>
                                    <!-- Button -->
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="position-absolute bottom-0 m-4">
            <div class="dropdown">
                <button class="btn btn-light btn-icon rounded-circle d-flex align-items-center" type="button"
                    aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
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
        </div>
    </main>


    <!-- Theme JS -->
    <script src="{{ asset('assets') }}/js/theme.min.js"></script>

    <script src="{{ asset('assets') }}/js/vendors/validation.js"></script>
</body>

</html>
