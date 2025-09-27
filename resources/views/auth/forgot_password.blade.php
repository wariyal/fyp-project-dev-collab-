<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DevCollab - Forgot Password</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="{{ url('/assets/css/authentication/forgot_password.css')}}" />
</head>
<body>
  <form class="forgot-form" action="{{ url('/user/forgotpassword/store') }}" method="POST">
    @csrf
    
    <h2>Forgot Password? <a href="{{ url('/') }}" class="logo">DevCollab</a></h2>
    <p>Enter your registered email to reset your password</p>

    @if(session('success'))
      <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="error">{{ session('error') }}</div>
    @endif

    <div class="form-group">
      <input type="email" placeholder="Enter your email" name="email" />
      <i class="fas fa-envelope input-icon"></i>
      @if ($errors->has('email'))
        <div class="error">{{ $errors->first('email') }}</div>
      @endif
    </div>

    <button type="submit">Send Reset Link</button>

    <p class="login-link">Remembered your password? <a href="{{ url('/') }}">Login here</a></p>
  </form>

  <script>
    // Form animation
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.querySelector('.forgot-form');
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