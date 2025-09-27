<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DevCollab - OTP Verification</title>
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
            padding: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            line-height: 1.6;
        }

        .container {
            background-color: #1c1c1c;
            padding: 2.5rem;
            border-radius: 12px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 25px rgba(0, 255, 200, 0.15);
            border: 1px solid #2a2a2a;
            animation: fadeIn 0.5s ease-out;
        }

        .heading {
            font-size: 1.8rem;
            color: #00ffc8;
            margin-bottom: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .heading span {
            font-size: 1.5rem;
        }

        p {
            color: #ccc;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        strong {
            color: #00ffc8;
            font-weight: 500;
        }

        .otp-box {
            font-size: 2.5rem;
            letter-spacing: 1rem;
            font-weight: bold;
            background-color: #2e2e2e;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            color: #00ffc8;
            margin: 2rem 0;
            border: 1px solid #3a3a3a;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .otp-box::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #00ffc8, #00bcd4);
            animation: progressBar 300s linear forwards;
        }

        .footer {
            font-size: 0.85rem;
            color: #777;
            margin-top: 2rem;
            border-top: 1px solid #2a2a2a;
            padding-top: 1.5rem;
        }

        .highlight {
            color: #00ffc8;
            font-weight: 500;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes progressBar {
            0% { width: 100%; }
            100% { width: 0%; }
        }

        /* Responsive design */
        @media (max-width: 640px) {
            .container {
                padding: 2rem;
            }
            
            .heading {
                font-size: 1.5rem;
            }
            
            .otp-box {
                font-size: 2rem;
                letter-spacing: 0.8rem;
                padding: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 20px;
            }
            
            .container {
                padding: 1.5rem;
            }
            
            .otp-box {
                font-size: 1.8rem;
                letter-spacing: 0.6rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="heading">
        <span>👋</span> Hi there!
    </div>
    <p>Thank you for registering at <strong>DevCollab</strong>.</p>
    <p>Here's your 5-digit verification code to complete your registration:</p>

    <div class="otp-box">{{ $otp }}</div>

    <p>This code will <span class="highlight">expire in 5 minutes</span>. Please use it to verify your email address.</p>
    <p>For security reasons, please don't share this code with anyone.</p>

    <div class="footer">
        If you didn't request this verification, you can safely ignore this email.<br><br>
        &mdash; The <span class="highlight">DevCollab</span> Team
    </div>
</div>
</body>
</html>