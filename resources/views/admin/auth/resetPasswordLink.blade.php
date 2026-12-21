<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Forgot Password | {{ config('app.name', 'Laravel') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Reset password" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link href="{{ asset('admin-assets/css/vendor.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('admin-assets/js/config.min.js') }}"></script>
</head>

<body class="authentication-bg login-page">

    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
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

                            <h2 class="fw-bold text-center">Reset Password</h2>
                            <p class="text-muted text-center mt-1 mb-4">Enter your email address and we'll send you an email with instructions to reset your password.</p>

                            <div class="px-4">
                                @if (session('status'))
                                    <div class="alert alert-success small">{{ session('status') }}</div>
                                @endif

                                <form method="POST" action="{{ route('password.email') }}" class="authentication-form">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email</label>
                                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                                        @error('email')
                                        <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mb-1 text-center d-grid ad-login-btn">
                                        <button class="btn btn-primary" type="submit">Send Reset Link</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <p class="mb-0 text-center">Back to <a href="{{ route('login') }}" class="text-reset fw-bold ms-1">Sign In</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin-assets/js/vendor.js') }}"></script>
    <script src="{{ asset('admin-assets/js/app.js') }}"></script>

</body>
</html>
