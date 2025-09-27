<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>DevCollab | Freelance Log In</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #121212;
      color: #ffffff;
      margin: 0;
      padding: 0;
    }

    .signup-container {
      max-width: 450px;
      margin: 150px auto;
      padding: 30px;
      background-color: #1e1e1e;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
    }

    h1 {
      text-align: center;
      color: #ffffff;
      margin-bottom: 20px;
    }

    .btn {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    .btn.google {
      background-color: #ffffff;
      color: #000000;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }

    .btn.google img {
      width: 20px;
      margin-right: 10px;
    }

    .divider {
      text-align: center;
      margin: 20px 0;
      position: relative;
    }

    .divider span {
      background: #1e1e1e;
      padding: 0 10px;
      color: #aaa;
    }

    .divider::before,
    .divider::after {
      content: '';
      position: absolute;
      top: 50%;
      width: 40%;
      height: 1px;
      background: #333;
    }

    .divider::before {
      left: 0;
    }

    .divider::after {
      right: 0;
    }

    form label {
      display: block;
      margin-top: 12px;
      font-weight: 500;
      color: #ccc;
    }

    form input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 6px;
      border: 1px solid #333;
      background-color: #2a2a2a;
      color: #fff;
      box-sizing: border-box;
    }

    .btn.primary {
      background-color: #4caf50;
      color: #fff;
      font-weight: bold;
      margin-top: 20px;
    }

    .small {
      text-align: center;
      margin-top: 20px;
      color: #888;
    }

    .small a {
      color: #4caf50;
      text-decoration: none;
    }

    .small a:hover {
      text-decoration: underline;
    }

    .forgot {
      text-align: right;
      margin-top: 5px;
    }

    .forgot a {
      color: #888;
      font-size: 14px;
      text-decoration: none;
    }

    .forgot a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <h1>Dev Collab Freealance</h1>

    <button class="btn google">
      <img src="https://cdnjs.cloudflare.com/ajax/libs/simple-icons/3.0.1/google.svg" alt="Google logo" />
      Continue with Google
    </button>

    <div class="divider"><span>or</span></div>

    <form id="login-form">
      <label for="email">Email Address</label>
      <input type="email" id="email" required placeholder="you@example.com" />

      <label for="password">Password</label>
      <input type="password" id="password" required placeholder="••••••••" />

      <div class="forgot">
        <a href="#">Forgot Password?</a>
      </div>

      <button type="submit" class="btn primary">Log In</button>
    </form>

    <p class="small">
      Don’t have an account?
      <a href="/freelance/freelancesignup.html">Sign Up</a>
    </p>
  </div>

  <script>
    document.getElementById('login-form').addEventListener('submit', e => {
      e.preventDefault();
      const email    = document.getElementById('email').value;
      const password = document.getElementById('password').value;

      // TODO: Connect with backend auth system
      console.log('Logging in:', { email, password });
      alert('✅ Login submitted! (connect API next)');
    });
  </script>
</body>
</html>
