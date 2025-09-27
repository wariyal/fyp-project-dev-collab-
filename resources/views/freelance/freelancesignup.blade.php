<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DevCollab | Sign Up</title>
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
      margin: 50px auto;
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

    form input,
    form select {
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
  </style>
</head>
<body>
  <div class="signup-container">
    <h1>Join Dev Collab Freelance</h1>

    <button class="btn google">
      <img src="https://cdnjs.cloudflare.com/ajax/libs/simple-icons/3.0.1/google.svg" alt="Google logo" />
      Continue with Google
    </button>

    <div class="divider"><span>or</span></div>

    <form id="signup-form">
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" required placeholder="John Doe" />

      <label for="email">Email Address</label>
      <input type="email" id="email" required placeholder="you@example.com" />

      <label for="username">Username</label>
      <input type="text" id="username" required placeholder="dev_user123" />

      <label for="role">Role</label>
      <select id="role" required>
        <option value="">Choose your role</option>
        <option value="freelancer">Freelancer</option>
        <option value="client">Client</option>
        <option value="both">Both</option>
      </select>

      <label for="password">Password</label>
      <input type="password" id="password" required placeholder="••••••••" />

      <label for="confirm-password">Confirm Password</label>
      <input type="password" id="confirm-password" required placeholder="••••••••" />

      <button type="submit" class="btn primary">Create Account</button>
    </form>

    <p class="small">
      Already have an account?
      <a href="/freelance/freelancelogin.html">Log In</a>
    </p>
  </div>

  <script>
    document.getElementById('signup-form').addEventListener('submit', e => {
      e.preventDefault();

      const name     = document.getElementById('fullname').value;
      const email    = document.getElementById('email').value;
      const username = document.getElementById('username').value;
      const role     = document.getElementById('role').value;
      const password = document.getElementById('password').value;
      const confirm  = document.getElementById('confirm-password').value;

      if (password !== confirm) {
        alert('❌ Passwords do not match!');
        return;
      }

      // TODO: Hook up with backend API
      console.log('Signup Data:', { name, email, username, role, password });
      alert('✅ Signup Successful (implement API next)');
    });
  </script>
</body>
</html>
