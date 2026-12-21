<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sign Up | {{ config('app.name', 'Laravel') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create an account" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link href="{{ asset('admin-assets/css/vendor.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="{{ asset('admin-assets/js/config.min.js') }}"></script>
</head>

<body class="authentication-bg login-page">

    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="card auth-card car-outr">
                        <div class="card-body px-3 py-5">
                            <div class="mx-auto mb-3 text-center auth-logo login-logo">
                                <a href="{{ route('login') }}" class="logo-dark text-decoration-none">
                                    <span class="fw-bold fs-4 text-dark">{{ config('app.name', 'Laravel') }}</span>
                                </a>

                                <a href="{{ route('login') }}" class="logo-light text-decoration-none">
                                    <span class="fw-bold fs-4 text-white">{{ config('app.name', 'Laravel') }}</span>
                                </a>
                            </div>

                            <h2 class="fw-bold text-center">Sign Up</h2>
                            <p class="text-muted text-center mt-1 mb-4">New to our platform? Sign up now! It only takes a minute.</p>

                            <div class="px-4">
                                <form method="POST" action="{{ route('register.store') }}" class="authentication-form">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Name<span style="color:#ff0000">*</span></label>
                                        <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" value="{{ old('name') }}" required>
                                        @error('name')
                                        <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email<span style="color:#ff0000">*</span></label>
                                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                                        @error('email')
                                        <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="phone">Phone<span style="color:#ff0000">*</span></label>
                                        <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter your phone number" value="{{ old('phone') }}" required>
                                        @error('phone')
                                        <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="password">Password<span style="color:#ff0000">*</span></label>
                                        <div class="input-group">
                                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                                            <span class="input-group-text">
                                                <i class="bi bi-eye-slash" id="togglePassword" style="cursor: pointer;"></i>
                                            </span>
                                        </div>
                                        @error('password')
                                        <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="password_confirmation">Confirm Password<span style="color:#ff0000">*</span></label>
                                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                                        @error('password_confirmation')
                                        <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-1 text-center d-grid ad-login-btn">
                                        <button class="btn btn-primary" type="submit">Sign Up</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <p class="mb-0 text-center">I already have an account <a href="{{ route('login') }}" class="text-reset fw-bold ms-1">Sign In</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin-assets/js/vendor.js') }}"></script>
    <script src="{{ asset('admin-assets/js/app.js') }}"></script>
    <script>
        window.addEventListener("DOMContentLoaded", function () {
            const togglePassword = document.querySelector("#togglePassword");
            const password = document.querySelector("#password");
            togglePassword.addEventListener("click", function () {
                const type = password.getAttribute("type") === "password" ? "text" : "password";
                password.setAttribute("type", type);
                this.classList.toggle("bi-eye");
                this.classList.toggle("bi-eye-slash");
            });
        });
    </script>
</body>
</html>
