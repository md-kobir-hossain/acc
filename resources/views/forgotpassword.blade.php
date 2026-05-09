<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Your Password</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
            color: #333;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 25px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        h2 {
            color: #0d6efd;
        }
        .btn {
            display: inline-block;
            background-color: #0d6efd;
            color: white !important;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #0b5ed7;
        }
        p {
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h2>Accounting Wizard Verification Code</h2>
        <p>Dear Club Admin,</p>
        <p>We received a request to reset your password from Accounting Wizard Club. Don’t worry — we all forget sometimes!  
        Simply click the button below to choose a new password:</p>
        
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ route('password.forgot.link', ['token' => $token]) }}" class="btn">
                🔑 Reset My Password
            </a>
        </p>

        <p>If you did not request a password reset, you can safely ignore this email.  
        Your account will remain secure.</p>

        <p>Stay safe,<br><strong>Accounting Wizard Club</strong></p>
    </div>
</body>
</html>
