<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Platform</title>
    <style>
        {!! !empty(getCustomCssAndJs('css')) ? getCustomCssAndJs('css') : '' !!}

        {!! getThemeFontsSettings() !!}

        {!! getThemeColorsSettings() !!}

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background-color: white !important;
            color: var(--primary-btn-color) !important;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            margin: -30px -30px 20px -30px;
            text-align: center;
        }
        .header h1 {
            color: var(--primary-btn-color) !important;
            margin: 10px 0 0 0;
        }
        .header img {
            max-height: 90px;
            width: auto;
            margin-bottom: 10px;
        }
        .credentials {
            background-color: #fff;
            border-left: 4px solid var(--primary) !important;
            padding: 15px;
            margin: 20px 0;
        }
        .credentials p {
            margin: 8px 0;
            color: #333;
        }
        .credentials strong {
            color: var(--primary) !important;
        }
        .password-box {
            background-color: #f0f0f0;
            padding: 10px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 16px;
            word-break: break-all;
            color: #333;
            display: inline-block;
            margin-top: 5px;
        }
        .button {
            display: inline-block;
            background-color: var(--primary) !important;
            color: var(--primary-btn-color) !important;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .button:hover {
            background-color: var(--primary-hover) !important;
            color: var(--primary-btn-color-hover) !important;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
        }
        .warning strong,
        .warning p {
            color: #856404;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
        .footer p {
            color: #666;
        }
        p {
            color: #333;
        }
    </style>
</head>
<body>
@php
    $generalSettings = getGeneralSettings();
@endphp
<div class="container">
    <div class="header">
        <img src="{{ url('public/'.$generalSettings['logo'])  ?? '' }}" class="img-cover" alt="Site Logo">
        <h4>Welcome to {{ $generalSettings['site_name'] }}</h4>
    </div>

    <p>Dear {{ $firstName }} {{ $lastName }},</p>

    <p>We're excited to inform you that an account has been created for you on our platform. You can now access all the features and resources available to you.</p>
    <p>Please find below your temporary login details:</p>

    <div class="credentials">
        <h3 style="margin-top: 0;">Your Login Credentials:</h3>
        <p><strong>Email:</strong> {{ $email }}</p>
        <p><strong>Password:</strong> <span class="password-box">{{ $password }}</span></p>

    </div>

    <div class="warning">
        <strong>⚠️ Important Security Notice:</strong>
        <p style="margin: 5px 0 0 0;">For security reasons, you will be required to change your temporary password on your first login. Use a strong password and do not share it with anyone. Keep your logins safe at all times.</p>
    </div>

    <p>To get started, click the button below to log in to your account:</p>

    <center>
        <a href="{{ config('app.url') }}/login" class="button">Log In to Your Account</a>
    </center>

    <p style="margin-top: 30px;">If you have any questions or need assistance, please don't hesitate to contact our support team.</p>

    <p>Best regards,<br>The Team</p>

    <div class="footer">
        <p>This is an automated message. Please do not reply to this email.</p>
        <p>If you did not expect this email, please contact our support team immediately.</p>
    </div>
</div>
</body>
</html>
