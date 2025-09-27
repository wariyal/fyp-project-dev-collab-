<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DevCollab - Reset Password</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="{{ url('/assets/css/authentication/reset.css') }}" />
</head>
<body>
  <form class="reset-form" action="{{ url('/user/resetpassword/store') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <h2>Reset Password  <a href="{{ url('/') }}" class="logo">DevCollab</a></h2>
    <p>Set a new password for your account</p>

    @if(session('success'))
      <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="error">{{ session('error') }}</div>
    @endif

    <div class="form-group">
      <input type="email" name="email" placeholder="Enter your email" />
      <i class="fas fa-envelope input-icon"></i>
      @if ($errors->has('email'))
        <div class="error">{{ $errors->first('email') }}</div>
      @endif
    </div>

    <div class="form-group">
      <input type="password" name="password" placeholder="New password" required />
      <i class="fas fa-lock input-icon"></i>
      @if ($errors->has('password'))
        <div class="error">{{ $errors->first('password') }}</div>
      @endif
      <div class="password-strength">
        <div class="strength-meter" id="strength-meter"></div>
      </div>
    </div>

    <div class="form-group">
      <input type="password" name="password_confirmation" placeholder="Confirm password" required />
      <i class="fas fa-lock input-icon"></i>
    </div>

    <button type="submit">Reset Password</button>

    <p class="login-link">Remembered your password? <a href="{{ url('/') }}">Login here</a></p>
  </form>

  <script>
    // Password strength indicator
    const passwordInput = document.querySelector('input[name="password"]');
    const strengthMeter = document.getElementById('strength-meter');
    
    if (passwordInput && strengthMeter) {
      passwordInput.addEventListener('input', function() {
        const strength = calculatePasswordStrength(this.value);
        strengthMeter.style.width = strength.percentage + '%';
        strengthMeter.style.backgroundColor = strength.color;
      });
      
      function calculatePasswordStrength(password) {
        const strength = {
          0: { color: '#ff5252', text: 'Very Weak' },
          1: { color: '#ff6b6b', text: 'Weak' },
          2: { color: '#ffb74d', text: 'Moderate' },
          3: { color: '#4caf50', text: 'Strong' },
          4: { color: '#00ffc8', text: 'Very Strong' }
        };
        
        let score = 0;
        if (password.length > 0) score += 1;
        if (password.length >= 8) score += 1;
        if (/[A-Z]/.test(password)) score += 1;
        if (/\d/.test(password)) score += 1;
        if (/[^A-Za-z0-9]/.test(password)) score += 1;
        
        score = Math.min(4, score);
        const percentage = score * 25;
        
        return {
          percentage: percentage,
          color: strength[score].color,
          text: strength[score].text
        };
      }
    }

    // Form animation
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.querySelector('.reset-form');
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