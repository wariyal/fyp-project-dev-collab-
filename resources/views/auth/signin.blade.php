<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DevCollab - Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="{{ url('/assets/css/authentication/login.css') }}" />
</head>
<body>
  <form class="login-form" action="{{ url('/user/signin/store') }}" method="POST">
    @csrf
    
    <h2>Welcome Back <a href="{{ url('/') }}" class="logo">DevCollab</a></h2>
    <p>Login to your account and continue building 🚀</p>
    
    @if(session('success'))
      <div class="message">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
      <div class="error">{{ session('error') }}</div>
    @endif
    
    <div class="form-group">
      <input type="email" placeholder="Email" name="email" required />
      <i class="fas fa-envelope input-icon"></i>
      @if ($errors->has('email'))
        <div class="error">{{ $errors->first('email') }}</div>
      @endif
    </div>

    <div class="form-group">
      <input type="password" placeholder="Password" name="password" required />
      <i class="fas fa-lock input-icon"></i>
      @if ($errors->has('password'))
        <div class="error">{{ $errors->first('password') }}</div>
      @endif
    </div>

    <div class="options">
      <label class="remember-me">
        <input type="checkbox" name="remember" /> Remember Me
      </label>
      <a href="{{ url('/user/forgotpassword/create') }}" class="forgot">Forgot Password?</a>
    </div>

    <button type="submit">Login</button>

    <p class="signup-link">New here? <a href="{{ url('/user/signup/create') }}">Create an account</a></p>
  </form>

  <script>
    // Form animation
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.querySelector('.login-form');
      if (form) {
        form.style.opacity = 0;
        setTimeout(() => {
          form.style.opacity = 1;
        }, 100);
      }
    });
  </script>
</body>
</html>