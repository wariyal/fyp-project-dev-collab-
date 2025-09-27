<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reset Your Password</title>
  <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    
    body {
      background-color: #0e0e0e;
      color: #fff;
      padding: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      line-height: 1.6;
    }
    
    .email-container {
      max-width: 600px;
      width: 100%;
      background: #1c1c1c;
      padding: 2.5rem;
      margin: 0 auto;
      border-radius: 12px;
      box-shadow: 0 0 25px rgba(0, 255, 200, 0.15);
      border: 1px solid #2a2a2a;
      animation: fadeIn 0.5s ease-out;
    }
    
    .logo {
      font-size: 2rem;
      font-weight: 700;
      color: #00ffc8;
      text-decoration: none;
      display: block;
      text-align: center;
      margin-bottom: 1.5rem;
      transition: all 0.3s ease;
    }
    
    .logo:hover {
      color: #00d1a0;
      transform: scale(1.02);
    }
    
    h2 {
      text-align: center;
      color: #00ffc8;
      margin-bottom: 1.5rem;
      font-size: 1.8rem;
    }
    
    p {
      font-size: 0.95rem;
      line-height: 1.6;
      margin-bottom: 1.5rem;
      color: #ccc;
    }
    
    .btn-container {
      margin: 2rem 0;
      text-align: center;
    }
    
    .btn {
      display: inline-block;
      background: #00ffc8;
      color: #000;
      padding: 14px 28px;
      text-decoration: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 12px rgba(0, 255, 200, 0.2);
    }
    
    .btn:hover {
      background: #00d1a0;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0, 255, 200, 0.3);
    }
    
    .footer {
      font-size: 0.8rem;
      text-align: center;
      color: #777;
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 1px solid #2a2a2a;
    }

    .highlight {
      color: #00ffc8;
      font-weight: 500;
    }

    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive design */
    @media (max-width: 640px) {
      .email-container {
        padding: 2rem;
      }
      
      h2 {
        font-size: 1.5rem;
      }
      
      .logo {
        font-size: 1.8rem;
      }
    }

    @media (max-width: 480px) {
      .email-container {
        padding: 1.5rem;
      }
      
      .btn {
        width: 100%;
        padding: 12px;
      }
    }
  </style>
</head>
<body>

  <div class="email-container">
    <a href="{{ url('/') }}" class="logo">DevCollab</a>

    <h2>Reset Your Password</h2>

    <p>Hello <span class="highlight">user</span>,</p>

    <p>You recently requested to reset your password for your DevCollab account. Click the button below to reset it. This password reset link will expire in <span class="highlight">24 hours</span>.</p>

    <div class="btn-container">
      <a href="{{ url('/user/resetpassword/create',$token) }}" class="btn">Reset Password</a>
    </div>

    <p>If you didn't request this password reset, please ignore this email or <a href="mailto:support@devcollab.com" style="color: #00ffc8; text-decoration: none;">contact our support team</a> if you have any concerns.</p>

    <p>For security reasons, we recommend:</p>
    <ul style="margin-left: 1.5rem; margin-bottom: 1.5rem; color: #ccc; font-size: 0.95rem;">
      <li style="margin-bottom: 0.5rem;">Not sharing your password with anyone</li>
      <li style="margin-bottom: 0.5rem;">Using a strong, unique password</li>
      <li>Changing your password regularly</li>
    </ul>

    <p>Thanks,<br>The <span class="highlight">DevCollab</span> Team</p>

    <div class="footer">
      © {{ date('Y') }} DevCollab. All rights reserved.<br>
      <span style="font-size: 0.7rem;">This email was sent to you as part of your DevCollab account.</span>
    </div>
  </div>

</body>
</html>