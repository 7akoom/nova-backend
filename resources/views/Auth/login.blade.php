<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
  <title>Nova logistic group | Sign in</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.0.3') }}" rel="stylesheet" />
</head>

<body class="">
  <main class="main-content mt-0">
    <section>
      <div class="page-header min-vh-60">
        <div class="container">
          <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
              <div class="card card-plain mt-4">
                <div class="card-header pb-0 text-right bg-transparent">
                  <div class="text-center mb-4">
                    <img src="{{ asset('assets/img/nova-logo.png') }}" alt="Nova Logistic Logo" class="img-fluid" style="max-width: 150px;">
                  </div>
                </div>
                <div class="card-body text-end">
                  
                  @if ($errors->any())
                    <div class="alert alert-danger text-white" role="alert">
                      <strong>خطأ!</strong>
                      <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    </div>
                  @endif

                  @if (session('error'))
                    <div class="alert alert-danger text-white" role="alert">
                      {{ session('error') }}
                    </div>
                  @endif

                  @if (session('success'))
                    <div class="alert alert-success text-white" role="alert">
                      {{ session('success') }}
                    </div>
                  @endif

                  <form role="form" method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    
                    <label>البريد الإلكتروني</label>
                    <div class="mb-3">
                      <input type="email" 
                             name="email" 
                             class="form-control @error('email') is-invalid @enderror" 
                             placeholder="example@email.com" 
                             value="{{ old('email') }}"
                             required 
                             autofocus>
                      @error('email')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <label>كلمة المرور</label>
                    <div class="mb-3">
                      <input type="password" 
                             name="password" 
                             class="form-control @error('password') is-invalid @enderror" 
                             placeholder="كلمة المرور"
                             required>
                      @error('password')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0">
                        تسجيل الدخول
                      </button>
                    </div>
                  </form>

                    <p class="text-center text-sm mt-3">
                        <a href="{{ route('password.request') }}" class="text-secondary font-weight-bold">
                            نسيت كلمة المرور؟
                        </a>
                    </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer py-5">
    <div class="container">
      <div class="row">
        <div class="col-8 mx-auto text-center mt-1">
          <p class="mb-0 text-secondary">
            By 
            <a href="https://lenda-agency.com/" target="_blank" 
                style="color: #007bff; text-decoration: underline;">
                Linda Agency
            </a>
          </p>
        </div>
      </div>
    </div>
  </footer>

  <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/soft-ui-dashboard.min.js?v=1.0.3') }}"></script>
</body>

</html>