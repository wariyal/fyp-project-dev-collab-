<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DevCollab - OTP Verification</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="{{ url('/assets/css/authentication/otp.css') }}" />
</head>
<body>
  <div class="otp-container">
    <h2>Verify Your Email From <a href="{{ url('/') }}" class="logo">DevCollab</a></h2>
    <p>We've sent a 5-digit verification code to your email address</p>

    @if($errors->any())
      <div class="error">{{ $errors->first() }}</div>
    @endif

    @if(session('message'))
      <div class="message">{{ session('message') }}</div>
    @endif

    <form id="otp-form" action="{{ url('/user/otp/verify') }}" method="POST">
      @csrf
      <input type="hidden" name="email" value="{{ $email }}">

      <div class="otp-inputs">
        <input type="text" maxlength="1" class="otp-digit" pattern="\d*" inputmode="numeric" autocomplete="one-time-code" />
        <input type="text" maxlength="1" class="otp-digit" pattern="\d*" inputmode="numeric" />
        <input type="text" maxlength="1" class="otp-digit" pattern="\d*" inputmode="numeric" />
        <input type="text" maxlength="1" class="otp-digit" pattern="\d*" inputmode="numeric" />
        <input type="text" maxlength="1" class="otp-digit" pattern="\d*" inputmode="numeric" />
      </div>

      <!-- This hidden input will hold final concatenated OTP -->
      <input type="hidden" name="otp" id="otp-value" />

      <button type="submit" class="verify-btn">Verify Code</button>
    </form>

    <div class="resend-text">
      Didn't receive the code? 
      <form action="{{ url('/user/otp/resend') }}" method="POST" style="display: inline;">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <button type="submit" class="resend-btn">Resend OTP</button>
      </form>
      <span class="timer" id="timer">(5:00)</span>
    </div>
  </div>

  <script>
    // OTP input handling
    const otpInputs = document.querySelectorAll('.otp-digit');
    const otpValue = document.getElementById('otp-value');
    const timerElement = document.getElementById('timer');
    let timeLeft = 300; // 5 minutes in seconds (5 * 60 = 300)

    // Auto-focus first input on load
    otpInputs[0].focus();

    otpInputs.forEach((input, index) => {
      input.addEventListener('input', (e) => {
        // Only allow numbers
        input.value = input.value.replace(/\D/g, '');
        
        if (input.value.length === 1 && index < otpInputs.length - 1) {
          otpInputs[index + 1].focus();
        }
        
        // Update hidden OTP value
        updateOTPValue();
      });

      input.addEventListener('keydown', (e) => {
        if (e.key === "Backspace" && input.value === '' && index > 0) {
          otpInputs[index - 1].focus();
        }
      });

      // Handle paste event
      input.addEventListener('paste', (e) => {
        e.preventDefault();
        const pasteData = e.clipboardData.getData('text/plain').replace(/\D/g, '');
        if (pasteData.length === otpInputs.length) {
          otpInputs.forEach((input, i) => {
            input.value = pasteData[i] || '';
          });
          updateOTPValue();
          otpInputs[otpInputs.length - 1].focus();
        }
      });
    });

    function updateOTPValue() {
      let otp = '';
      otpInputs.forEach(i => otp += i.value);
      otpValue.value = otp;
    }

    // Timer functionality
    function startTimer() {
      const timerInterval = setInterval(() => {
        timeLeft--;
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timerElement.textContent = `(${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')})`;
        
        if (timeLeft <= 0) {
          clearInterval(timerInterval);
          timerElement.textContent = "(Code expired)";
        }
      }, 1000);
    }

    // Start timer on page load
    startTimer();

    // Form animation
    document.addEventListener('DOMContentLoaded', () => {
      const container = document.querySelector('.otp-container');
      if (container) {
        container.style.opacity = 0;
        setTimeout(() => {
          container.style.opacity = 1;
        }, 100);
      }
    });
  </script>
</body>
</html>