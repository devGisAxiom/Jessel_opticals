@extends('layouts.user_type.guest')

@section('content')
<style>
  .login-brand {
    background: linear-gradient(310deg, #2152ff, #21d4fd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  
  .login-card {
    border-radius: 1rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    border: none;
  }
  
  .login-card .card-header {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 1.5rem;
  }
  
  .btn-signin {
    background: linear-gradient(310deg, #2152ff, #21d4fd);
    border: none;
    border-radius: 0.5rem;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
    color: white !important;
  }
  
  .btn-signin:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(33, 82, 255, 0.3);
  }
  
  .form-control {
    border-radius: 0.5rem;
    border: 1px solid #e9ecef;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
  }
  
  .form-control:focus {
    border-color: #2152ff;
    box-shadow: 0 0 0 0.2rem rgba(33, 82, 255, 0.25);
  }
  
  .logo-container {
    display: flex;
    justify-content: center;
    align-items: center;
  }
  
  .login-logo {
    max-width: 120px;
    height: auto;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
    transition: transform 0.3s ease;
  }
  
  .login-logo:hover {
    transform: scale(1.05);
  }
  
  .login-card .form-check {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
  }
  
  .login-card .form-check-input {
    margin-right: 0.5rem;
    margin-top: 0;
  }
  
  .login-card .form-check-label {
    margin-bottom: 0 !important;
    color: #495057 !important;
    font-size: 0.875rem !important;
    background: none !important;
    border-radius: 0 !important;
    width: auto !important;
    height: auto !important;
    display: inline !important;
    cursor: pointer;
  }
  
  .login-card .form-check-label:hover {
    background: none !important;
    transform: none !important;
  }
</style>

  <main class="main-content  mt-0">
    <section>
      <div class="page-header min-vh-75">
        <div class="container">
          <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
              <div class="card card-plain mt-8 login-card">
                <div class="card-header pb-0 text-left bg-transparent">
                  <div class="text-center mb-3">
                    <div class="logo-container mb-3">
                      <img src="{{ asset('assets/img/jessal-opticals-logo.png') }}" alt="Jessal Opticals" class="login-logo">
                    </div>
                    <h2 class="font-weight-bolder login-brand mb-0">Jessal Opticals</h2>
                    <p class="text-muted mb-0">Inventory Management System</p>
                  </div>
                </div>
                <div class="card-body">
                  <form role="form" method="POST" action="/session">
                    @csrf
                    <label>Email Address</label>
                    <div class="mb-3">
                      <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email address" aria-label="Email" aria-describedby="email-addon">
                      @error('email')
                        <p class="text-danger text-xs mt-2">{{ $message }}</p>
                      @enderror
                    </div>
                    <label>Password</label>
                    <div class="mb-3">
                      <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" aria-label="Password" aria-describedby="password-addon">
                      @error('password')
                        <p class="text-danger text-xs mt-2">{{ $message }}</p>
                      @enderror
                    </div>
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" id="rememberMe" checked="">
                      <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                    <div class="text-center">
                      <button type="submit" class="btn btn-signin w-100 mt-4 mb-0">Sign In to Dashboard</button>
                    </div>
                  </form>
                </div>
                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                <small class="text-muted">Forgot your password? 
                  <a href="/login/forgot-password" class="text-info text-gradient font-weight-bold">Reset it here</a>
                </small>
                  <p class="mb-4 text-sm mx-auto">
                    Need help? Contact your system administrator
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n8">
                <div class="oblique-image bg-cover position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6" style="background-image:url('../assets/img/curved-images/curved6.jpg')"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

@endsection
