<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="utf-8" />
     <title>Sign In | {{ config('app.name', 'Laravel') }}</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="description" content="Admin panel sign in" />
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

                                   <h2 class="fw-bold text-center">Sign In</h2>
                                   <p class="text-muted text-center mt-1 mb-4">Enter your email address and password to <br> access admin panel.</p>

                                   <div class="px-4">
                                        @if (session('status'))
                                             <div class="alert alert-success small">{{ session('status') }}</div>
                                        @endif

                                        <form method="POST" action="{{ route('login.store') }}" class="authentication-form">
                                             @csrf
                                             <div class="mb-3">
                                                  <label class="form-label" for="email">Email</label>
                                                  <input type="email" id="email" name="email" class="form-control"
                                                            placeholder="Enter your email" value="{{ old('email') }}" required autofocus>
                                                  @error('email')
                                                       <span class="text-danger small">{{ $message }}</span>
                                                  @enderror
                                             </div>

                                             <div class="mb-3">
                                                  <div class="d-flex justify-content-between align-items-center">
                                                       <label class="form-label" for="password">Password</label>
                                                       <a href="{{ route('password.request') }}" class="text-muted small">Forgot password?</a>
                                                  </div>
                                                  <input type="password" id="password" name="password" class="form-control"
                                                            placeholder="Enter your password" required>
                                                  @error('password')
                                                       <span class="text-danger small">{{ $message }}</span>
                                                  @enderror
                                             </div>

                                             <div class="mb-3">
                                                  <div class="form-check">
                                                       <input type="checkbox" name="remember" class="form-check-input" id="checkbox-signin">
                                                       <label class="form-check-label" for="checkbox-signin">Remember me</label>
                                                  </div>
                                             </div>

                                             @if ($errors->any())
                                                  <div class="alert alert-danger">
                                                       <ul class="mb-0">
                                                            @foreach ($errors->all() as $error)
                                                                 <li class="small">{{ $error }}</li>
                                                            @endforeach
                                                       </ul>
                                                  </div>
                                             @endif

                                             <div class="mb-1 text-center d-grid ad-login-btn">
                                                  <button class="btn btn-primary" type="submit">Sign In</button>
                                             </div>
                                        </form>
                                   </div>
                              </div>
                         </div>

                         @if (Route::has('register'))
                              <p class="mb-0 text-center">Don't have an account? <a href="{{ route('register') }}" class="text-reset fw-bold ms-1">Sign Up</a></p>
                         @endif
                    </div>
               </div>
          </div>
     </div>

     <script src="{{ asset('admin-assets/js/vendor.js') }}"></script>
     <script src="{{ asset('admin-assets/js/app.js') }}"></script>

</body>
</html>
