<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Admin Account - Sapphital</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            width: 100%;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }

        .academy-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 50px;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }

        .academy-badge-text {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .academy-name {
            font-size: 1.2rem;
            color: #fbbf24;
            margin-left: 8px;
        }

        .header-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .header-icon svg {
            width: 40px;
            height: 40px;
            fill: #1e3a8a;
        }

        .header h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            font-weight: 700;
        }

        .header p {
            font-size: 1rem;
            opacity: 0.95;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 30px;
            color: white;
        }

        .form-header h2 {
            font-size: 1.8rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .form-body {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-row-three {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        label {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        label svg {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            fill: #3b82f6;
        }

        .required {
            color: #dc2626;
            margin-left: 4px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .password-field {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #3b82f6;
        }

        .password-toggle svg {
            width: 20px;
            height: 20px;
        }

        .password-strength {
            margin-top: 8px;
            font-size: 0.85rem;
            display: none;
        }

        .password-strength.show {
            display: block;
        }

        .strength-bar {
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 4px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak { background: #dc2626; width: 33%; }
        .strength-medium { background: #f59e0b; width: 66%; }
        .strength-strong { background: #059669; width: 100%; }

        .error-message {
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 6px;
            display: none;
            align-items: center;
            gap: 4px;
        }

        .error-message.show {
            display: flex;
        }

        .error-message svg {
            width: 16px;
            height: 16px;
            fill: #dc2626;
        }

        input.error {
            border-color: #dc2626;
        }

        .success-message {
            color: #059669;
            font-size: 0.85rem;
            margin-top: 6px;
            display: none;
            align-items: center;
            gap: 4px;
        }

        .success-message.show {
            display: flex;
        }

        .success-message svg {
            width: 16px;
            height: 16px;
            fill: #059669;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .submit-btn svg {
            width: 22px;
            height: 22px;
            fill: white;
        }

        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .required-note {
            text-align: center;
            color: #64748b;
            font-size: 0.85rem;
            margin-top: 20px;
        }

        .info-box {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .info-box p {
            color: #1e40af;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .form-row, .form-row-three {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 1.8rem;
            }

            .form-body {
                padding: 30px 20px;
            }
        }

        .success-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .success-modal.show {
            display: flex;
        }

        .success-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 500px;
            animation: scaleIn 0.3s ease-out;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: #d1fae5;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .success-icon svg {
            width: 45px;
            height: 45px;
            fill: #059669;
        }

        .success-content h2 {
            font-size: 2rem;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .success-content p {
            color: #64748b;
            margin-bottom: 25px;
        }

        .success-details {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 10px;
            text-align: left;
            margin-bottom: 20px;
        }

        .success-details p {
            margin: 10px 0;
            font-size: 0.9rem;
        }

        .success-details strong {
            color: #1e293b;
        }

        .btn-primary {
            width: 100%;
            padding: 14px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 1rem;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="academy-badge">
            <span class="academy-badge-text">Academy:</span>
            <span class="academy-name" id="academyName">{{ $tenant_name ?? 'New Academy' }}</span>
        </div>
        <div class="header-icon">
            <svg viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
        </div>
        <h1>Create Admin Account</h1>
        <p>Setup the administrator account for your academy</p>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h2>Administrator Details</h2>
            <p>This will be the primary admin with full access</p>
        </div>

        <div class="form-body">
            <div class="info-box">
                <p><strong>Important:</strong> This account will have full administrative privileges. Choose a strong password and keep the credentials secure.</p>
            </div>

            <div class="form-row-three">
                <div class="form-group">
                    <label>
                        <svg viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z"/>
                        </svg>
                        First Name<span class="required">*</span>
                    </label>
                    <input type="text" id="first_name" name="first_name" placeholder="John">
                    <div class="error-message" id="error_first_name">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <span>First name is required</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <svg viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z"/>
                        </svg>
                        Middle Name
                    </label>
                    <input type="text" id="middle_name" name="middle_name" placeholder="Robert">
                </div>

                <div class="form-group">
                    <label>
                        <svg viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z"/>
                        </svg>
                        Last Name<span class="required">*</span>
                    </label>
                    <input type="text" id="last_name" name="last_name" placeholder="Doe">
                    <div class="error-message" id="error_last_name">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <span>Last name is required</span>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>
                        <svg viewBox="0 0 24 24">
                            <path d="M20 4H4C2.9 4 2.01 4.9 2.01 6L2 18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z"/>
                        </svg>
                        Email Address<span class="required">*</span>
                    </label>
                    <input type="email" id="email" name="email" placeholder="admin@academy.com">
                    <div class="error-message" id="error_email">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <span>Valid email is required</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <svg viewBox="0 0 24 24">
                            <path d="M6.62 10.79C8.06 13.62 10.38 15.94 13.21 17.38L15.41 15.18C15.69 14.9 16.08 14.82 16.43 14.93C17.55 15.3 18.75 15.5 20 15.5C20.55 15.5 21 15.95 21 16.5V20C21 20.55 20.55 21 20 21C10.61 21 3 13.39 3 4C3 3.45 3.45 3 4 3H7.5C8.05 3 8.5 3.45 8.5 4C8.5 5.25 8.7 6.45 9.07 7.57C9.18 7.92 9.1 8.31 8.82 8.59L6.62 10.79Z"/>
                        </svg>
                        Phone Number<span class="required">*</span>
                    </label>
                    <input type="tel" id="phone_number" name="phone_number" placeholder="+1 (555) 123-4567">
                    <div class="error-message" id="error_phone_number">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <span>Phone number is required</span>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>
                        <svg viewBox="0 0 24 24">
                            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                        </svg>
                        Password<span class="required">*</span>
                    </label>
                    <div class="password-field">
                        <input type="password" id="password" name="password" placeholder="Enter strong password">
                        <span class="password-toggle" onclick="togglePassword('password')">
                            <svg id="eye-password" viewBox="0 0 24 24">
                                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="password-strength" id="password_strength">
                        <span id="strength_text">Password strength: <strong id="strength_level">Weak</strong></span>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strength_fill"></div>
                        </div>
                    </div>
                    <div class="error-message" id="error_password">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <span>Password must be at least 8 characters</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <svg viewBox="0 0 24 24">
                            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                        </svg>
                        Confirm Password<span class="required">*</span>
                    </label>
                    <div class="password-field">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password">
                        <span class="password-toggle" onclick="togglePassword('confirm_password')">
                            <svg id="eye-confirm_password" viewBox="0 0 24 24">
                                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="error-message" id="error_confirm_password">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <span>Passwords do not match</span>
                    </div>
                    <div class="success-message" id="success_confirm_password">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        <span>Passwords match</span>
                    </div>
                </div>
            </div>

            <button type="button" class="submit-btn" id="submitBtn" onclick="submitForm()">
                <svg viewBox="0 0 24 24">
                    <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z"/>
                </svg>
                <span>Create Admin Account</span>
            </button>

            <div class="required-note">* Required fields</div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="success-modal" id="successModal">
    <div class="success-content">
        <div class="success-icon">
            <svg viewBox="0 0 24 24">
                <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z"/>
            </svg>
        </div>
        <h2>Admin Account Created!</h2>
        <p>The administrator account has been successfully created.</p>
        <div class="success-details">
            <p><strong>Name:</strong> <span id="success_name"></span></p>
            <p><strong>Email:</strong> <span id="success_email"></span></p>
            <p><strong>Academy:</strong> <span id="success_academy"></span></p>
        </div>
        <button class="btn-primary" onclick="loginToAcademy()">Login to Academy</button>
    </div>
</div>

<script>
    const tenantId = '{{ $tenant_id ?? '' }}';
    const tenantDomain = '{{ $tenant_domain ?? '' }}';
    const tenantName = '{{ $tenant_name ?? '' }}';

    // Password visibility toggle
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const eye = document.getElementById('eye-' + fieldId);

        if (field.type === 'password') {
            field.type = 'text';
            eye.innerHTML = '<path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>';
        } else {
            field.type = 'password';
            eye.innerHTML = '<path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>';
        }
    }

    // Password strength checker
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthDiv = document.getElementById('password_strength');
        const strengthFill = document.getElementById('strength_fill');
        const strengthText = document.getElementById('strength_level');

        if (password.length === 0) {
            strengthDiv.classList.remove('show');
            return;
        }

        strengthDiv.classList.add('show');

        let strength = 0;

        // Length check
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;

        // Character type checks
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;

        // Update UI
        strengthFill.className = 'strength-fill';

        if (strength <= 2) {
            strengthFill.classList.add('strength-weak');
            strengthText.textContent = 'Weak';
            strengthText.style.color = '#dc2626';
        } else if (strength <= 4) {
            strengthFill.classList.add('strength-medium');
            strengthText.textContent = 'Medium';
            strengthText.style.color = '#f59e0b';
        } else {
            strengthFill.classList.add('strength-strong');
            strengthText.textContent = 'Strong';
            strengthText.style.color = '#059669';
        }
    });

    // Confirm password match checker
    document.getElementById('confirm_password').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;

        if (confirmPassword.length === 0) {
            hideError('confirm_password');
            document.getElementById('success_confirm_password').classList.remove('show');
            return;
        }

        if (password === confirmPassword) {
            hideError('confirm_password');
            document.getElementById('success_confirm_password').classList.add('show');
        } else {
            showError('confirm_password', 'Passwords do not match');
            document.getElementById('success_confirm_password').classList.remove('show');
        }
    });

    function validateForm() {
        let isValid = true;

        // First name validation
        const firstName = document.getElementById('first_name').value.trim();
        if (!firstName || firstName.length < 2) {
            showError('first_name', 'First name must be at least 2 characters');
            isValid = false;
        } else {
            hideError('first_name');
        }

        // Last name validation
        const lastName = document.getElementById('last_name').value.trim();
        if (!lastName || lastName.length < 2) {
            showError('last_name', 'Last name must be at least 2 characters');
            isValid = false;
        } else {
            hideError('last_name');
        }

        // Email validation
        const email = document.getElementById('email').value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            showError('email', 'Please enter a valid email address');
            isValid = false;
        } else {
            hideError('email');
        }

        // Phone validation
        const phone = document.getElementById('phone_number').value.trim();
        const phoneRegex = /^[+]?[\d\s()-]+$/;
        if (!phone || !phoneRegex.test(phone)) {
            showError('phone_number', 'Please enter a valid phone number');
            isValid = false;
        } else {
            hideError('phone_number');
        }

        // Password validation
        const password = document.getElementById('password').value;
        if (password.length < 8) {
            showError('password', 'Password must be at least 8 characters');
            isValid = false;
        } else {
            hideError('password');
        }

        // Confirm password validation
        const confirmPassword = document.getElementById('confirm_password').value;
        if (password !== confirmPassword) {
            showError('confirm_password', 'Passwords do not match');
            document.getElementById('success_confirm_password').classList.remove('show');
            isValid = false;
        } else {
            hideError('confirm_password');
        }

        return isValid;
    }

    function showError(field, message) {
        document.getElementById(field).classList.add('error');
        const errorEl = document.getElementById('error_' + field);
        errorEl.querySelector('span').textContent = message;
        errorEl.classList.add('show');
    }

    function hideError(field) {
        document.getElementById(field).classList.remove('error');
        document.getElementById('error_' + field).classList.remove('show');
    }

    function submitForm() {
        if (!validateForm()) {
            return;
        }

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="spinner"></div><span>Creating Account...</span>';

        const formData = {
            tenant_id: tenantId,
            first_name: document.getElementById('first_name').value.trim(),
            middle_name: document.getElementById('middle_name').value.trim(),
            last_name: document.getElementById('last_name').value.trim(),
            email: document.getElementById('email').value.trim(),
            phone_number: document.getElementById('phone_number').value.trim(),
            password: document.getElementById('password').value,
            password_confirmation: document.getElementById('confirm_password').value
        };

        // Submit to Laravel backend
        fetch("{{ route('install.storeAdmin', $tenant->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log(data)
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        alert('Admin account created successfully, but redirect URL missing.');
                    }
                } else {
                    // Show errors
                    if (data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            showError(field, data.errors[field][0]);
                        });
                    } else {
                        alert('Error: ' + (data.message || 'Failed to create admin account'));
                    }
                    resetSubmitButton();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                resetSubmitButton();
            });
    }

    function resetSubmitButton() {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z"/></svg><span>Create Admin Account</span>';
    }

    function loginToAcademy() {
        window.location.href = 'http://' + tenantDomain + '/admin';
    }
</script>
</body>
</html>
