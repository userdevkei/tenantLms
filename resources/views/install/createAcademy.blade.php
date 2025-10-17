<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register New Academy - Sapphital</title>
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
            max-width: 800px;
            width: 100%;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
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
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            font-weight: 700;
        }

        .header p {
            font-size: 1.1rem;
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
        textarea {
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
        textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .domain-input {
            font-family: 'Courier New', monospace;
            background-color: #f1f5f9;
        }

        .subdomain-hint {
            margin-top: 8px;
            font-size: 0.85rem;
            color: #64748b;
        }

        .subdomain-hint strong {
            color: #3b82f6;
        }

        .checkbox-group {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
        }

        .checkbox-label {
            display: flex;
            align-items: flex-start;
            cursor: pointer;
        }

        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 12px;
            cursor: pointer;
            accent-color: #3b82f6;
        }

        .checkbox-text {
            flex: 1;
        }

        .checkbox-text strong {
            display: block;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .checkbox-text span {
            color: #64748b;
            font-size: 0.9rem;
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

        input.error,
        textarea.error {
            border-color: #dc2626;
        }

        .checking-availability {
            color: #3b82f6;
            font-size: 0.85rem;
            margin-top: 6px;
            display: none;
            align-items: center;
            gap: 6px;
        }

        .checking-availability.show {
            display: flex;
        }

        .checking-availability .spinner-small {
            border: 2px solid rgba(59, 130, 246, 0.3);
            border-top: 2px solid #3b82f6;
            border-radius: 50%;
            width: 14px;
            height: 14px;
            animation: spin 0.8s linear infinite;
        }

        /* Progress Modal Styles */
        .progress-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .progress-modal.show {
            display: flex;
        }

        .progress-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            max-width: 600px;
            width: 90%;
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

        .progress-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .progress-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            position: relative;
        }

        .progress-icon svg {
            width: 40px;
            height: 40px;
            fill: white;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .progress-header h2 {
            font-size: 1.8rem;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .progress-header p {
            color: #64748b;
            font-size: 1rem;
        }

        .progress-bar-container {
            width: 100%;
            height: 12px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
            position: relative;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
            background-size: 200% 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
            animation: shimmer 2s linear infinite;
            position: relative;
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .progress-percentage {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .progress-steps {
            list-style: none;
            padding: 0;
        }

        .progress-step {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .progress-step.active {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
        }

        .progress-step.completed {
            background: #d1fae5;
            border-left: 4px solid #059669;
        }

        .step-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            background: #e2e8f0;
            color: #64748b;
            font-weight: 600;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .progress-step.active .step-icon {
            background: #3b82f6;
            color: white;
        }

        .progress-step.completed .step-icon {
            background: #059669;
            color: white;
        }

        .step-text {
            flex: 1;
        }

        .step-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .step-description {
            font-size: 0.85rem;
            color: #64748b;
        }

        .step-spinner {
            width: 20px;
            height: 20px;
            border: 3px solid #e2e8f0;
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        .step-checkmark {
            color: #059669;
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 2rem;
            }

            .form-body {
                padding: 30px 20px;
            }

            .progress-content {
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
        }

        .success-details p {
            margin: 10px 0;
            font-size: 0.9rem;
        }

        .success-details strong {
            color: #1e293b;
        }

        .success-actions {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }

        .btn-primary, .btn-secondary {
            flex: 1;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #1e293b;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="header-icon">
            <svg viewBox="0 0 24 24">
                <path d="M12 3L1 9L5 11.18V17.18L12 21L19 17.18V11.18L21 10.09V17H23V9L12 3ZM18.82 9L12 12.72L5.18 9L12 5.28L18.82 9ZM17 15.99L12 18.72L7 15.99V12.27L12 15L17 12.27V15.99Z"/>
            </svg>
        </div>
        <h1>Register New Academy</h1>
        <p>Create a new multi-tenant academy environment</p>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h2>Academy Information</h2>
            <p>Fill in the details to create a new tenant</p>
        </div>

        <div class="form-body">
            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24">
                        <path d="M12 3L1 9L5 11.18V17.18L12 21L19 17.18V11.18L21 10.09V17H23V9L12 3Z"/>
                    </svg>
                    Academy Name<span class="required">*</span>
                </label>
                <input type="text" id="tenant_name" name="tenant_name" placeholder="e.g., Tech Academy Pro">
                <div class="checking-availability" id="checking_tenant_name">
                    <div class="spinner-small"></div>
                    <span>Checking availability...</span>
                </div>
                <div class="error-message" id="error_tenant_name">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    <span>Academy name is required</span>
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
                    <input type="email" id="tenant_email" name="tenant_email" placeholder="admin@techacademy.com">
                    <div class="checking-availability" id="checking_tenant_email">
                        <div class="spinner-small"></div>
                        <span>Checking availability...</span>
                    </div>
                    <div class="error-message" id="error_tenant_email">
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
                        Phone Number
                    </label>
                    <input type="tel" id="tenant_phone" name="tenant_phone" placeholder="+1 (555) 123-4567">
                    <div class="error-message" id="error_tenant_phone">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        <span>Invalid phone format</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22S19 14.25 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5S14.5 7.62 14.5 9 13.38 11.5 12 11.5Z"/>
                    </svg>
                    Physical Address
                </label>
                <textarea id="tenant_address" name="tenant_address" placeholder="123 Main Street, City, State, ZIP"></textarea>
            </div>

            <div class="form-group">
                <label>
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM11 19.93C7.05 19.44 4 16.08 4 12C4 11.38 4.08 10.79 4.21 10.21L9 15V16C9 17.1 9.9 18 11 18V19.93ZM17.9 17.39C17.64 16.58 16.9 16 16 16H15V13C15 12.45 14.55 12 14 12H8V10H10C10.55 10 11 9.55 11 9V7H13C14.1 7 15 6.1 15 5V4.59C17.93 5.78 20 8.65 20 12C20 14.08 19.2 15.97 17.9 17.39Z"/>
                    </svg>
                    Domain Name<span class="required">*</span>
                </label>
                <input type="text" id="tenant_domain" name="tenant_domain" class="domain-input" placeholder="techacademy">
                <div class="checking-availability" id="checking_tenant_domain">
                    <div class="spinner-small"></div>
                    <span>Checking availability...</span>
                </div>
                <div class="error-message" id="error_tenant_domain">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    <span>Valid domain name required</span>
                </div>
                <div class="subdomain-hint">
                    Full URL will be: <strong id="subdomain_preview">academy.example.com</strong>
                </div>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="is_active" name="is_active" checked>
                        <div class="checkbox-text">
                            <strong>Activate Academy Immediately</strong>
                            <span>Users can access the academy right after creation</span>
                        </div>
                    </label>
                </div>
            </div>

            <button type="button" class="submit-btn" id="submitBtn" onclick="submitForm()">
                <svg viewBox="0 0 24 24">
                    <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z"/>
                </svg>
                <span>Register Academy</span>
            </button>

            <div class="required-note">* Required fields</div>
        </div>
    </div>
</div>

<!-- Progress Modal -->
<div class="progress-modal" id="progressModal">
    <div class="progress-content">
        <div class="progress-header">
            <div class="progress-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3L1 9L5 11.18V17.18L12 21L19 17.18V11.18L21 10.09V17H23V9L12 3Z"/>
                </svg>
            </div>
            <h2>Creating Academy</h2>
            <p>Please wait while we set up your environment</p>
        </div>

        <div class="progress-bar-container">
            <div class="progress-bar" id="progressBar" style="width: 0%"></div>
        </div>

        <div class="progress-percentage" id="progressPercentage">0%</div>

        <ul class="progress-steps" id="progressSteps">
            <li class="progress-step" id="step1">
                <div class="step-icon">1</div>
                <div class="step-text">
                    <div class="step-title">Validating Information</div>
                    <div class="step-description">Checking academy details...</div>
                </div>
                <div class="step-spinner" id="spinner1" style="display: none;"></div>
                <div class="step-checkmark" id="check1" style="display: none;">✓</div>
            </li>
            <li class="progress-step" id="step2">
                <div class="step-icon">2</div>
                <div class="step-text">
                    <div class="step-title">Creating Database</div>
                    <div class="step-description">Setting up isolated database...</div>
                </div>
                <div class="step-spinner" id="spinner2" style="display: none;"></div>
                <div class="step-checkmark" id="check2" style="display: none;">✓</div>
            </li>
            <li class="progress-step" id="step3">
                <div class="step-icon">3</div>
                <div class="step-text">
                    <div class="step-title">Running Migrations</div>
                    <div class="step-description">Creating database tables...</div>
                </div>
                <div class="step-spinner" id="spinner3" style="display: none;"></div>
                <div class="step-checkmark" id="check3" style="display: none;">✓</div>
            </li>
            <li class="progress-step" id="step4">
                <div class="step-icon">4</div>
                <div class="step-text">
                    <div class="step-title">Seeding Data</div>
                    <div class="step-description">Populating initial data...</div>
                </div>
                <div class="step-spinner" id="spinner4" style="display: none;"></div>
                <div class="step-checkmark" id="check4" style="display: none;">✓</div>
            </li>
            <li class="progress-step" id="step5">
                <div class="step-icon">5</div>
                <div class="step-text">
                    <div class="step-title">Finalizing Setup</div>
                    <div class="step-description">Completing registration...</div>
                </div>
                <div class="step-spinner" id="spinner5" style="display: none;"></div>
                <div class="step-checkmark" id="check5" style="display: none;">✓</div>
            </li>
        </ul>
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
        <h2>Success!</h2>
        <p>Academy has been successfully created and is ready to use.</p>
        <div class="success-details">
            <p><strong>Academy:</strong> <span id="success_name"></span></p>
            <p><strong>Full URL:</strong> <span id="success_subdomain"></span></p>
            <p><strong>Email:</strong> <span id="success_email"></span></p>
        </div>
        <div class="success-actions">
            <button class="btn-secondary" onclick="createAdminAccount()">Create Admin Account</button>
            <button class="btn-primary" onclick="visitAcademy()">Visit Academy</button>
        </div>
    </div>
</div>

<script>
    let checkTimeout = null;
    let progressInterval = null;
    let createdDomain = '';
    let tenantId = null;

    // Auto-generate domain name from academy name
    document.getElementById('tenant_name').addEventListener('input', function() {
        const name = this.value;
        const domain = name.toLowerCase()
            .replace(/[^a-z0-9]/g, '')
            .substring(0, 50);

        document.getElementById('tenant_domain').value = domain;
        updateSubdomainPreview();

        clearTimeout(checkTimeout);
        checkTimeout = setTimeout(() => checkUniqueness('name', name.trim()), 500);
    });

    document.getElementById('tenant_email').addEventListener('input', function() {
        clearTimeout(checkTimeout);
        checkTimeout = setTimeout(() => checkUniqueness('email', this.value.trim()), 500);
    });

    document.getElementById('tenant_domain').addEventListener('input', function() {
        updateSubdomainPreview();
        clearTimeout(checkTimeout);
        checkTimeout = setTimeout(() => checkUniqueness('domain', this.value.trim()), 500);
    });

    function updateSubdomainPreview() {
        const baseUrl = "{{ env('APP_ENV') == 'local' ? 'lms.test' : env('BASE_URL') }}";
        const subdomain = document.getElementById('tenant_domain').value || 'academy';
        document.getElementById('subdomain_preview').textContent = subdomain + '.' + baseUrl;
    }

    function checkUniqueness(field, value) {
        if (!value) return;

        const fieldMap = {
            'name': 'tenant_name',
            'email': 'tenant_email',
            'domain': 'tenant_domain'
        };

        const fieldId = fieldMap[field];
        showChecking(fieldId);

        fetch('{{ route('install.checkUniqueness') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ field: field, value: value })
        })
            .then(response => response.json())
            .then(data => {
                hideChecking(fieldId);
                if (!data.available) {
                    showError(fieldId, data.message || `This ${field} is already taken`);
                } else {
                    hideError(fieldId);
                }
            })
            .catch(error => {
                hideChecking(fieldId);
                console.error('Error checking uniqueness:', error);
            });
    }

    function showChecking(field) {
        document.getElementById('checking_' + field).classList.add('show');
        hideError(field);
    }

    function hideChecking(field) {
        document.getElementById('checking_' + field).classList.remove('show');
    }

    function validateForm() {
        let isValid = true;

        const name = document.getElementById('tenant_name').value.trim();
        if (!name || name.length < 3) {
            showError('tenant_name', 'Academy name must be at least 3 characters');
            isValid = false;
        } else {
            hideError('tenant_name');
        }

        const email = document.getElementById('tenant_email').value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            showError('tenant_email', 'Valid email address is required');
            isValid = false;
        } else {
            hideError('tenant_email');
        }

        const phone = document.getElementById('tenant_phone').value.trim();
        if (phone) {
            const phoneRegex = /^[+]?[\d\s()-]+$/;
            if (!phoneRegex.test(phone)) {
                showError('tenant_phone', 'Invalid phone number format');
                isValid = false;
            } else {
                hideError('tenant_phone');
            }
        } else {
            hideError('tenant_phone');
        }

        const domain = document.getElementById('tenant_domain').value.trim();
        const domainRegex = /^[a-z0-9]+$/;
        if (!domain || !domainRegex.test(domain)) {
            showError('tenant_domain', 'Domain can only contain lowercase letters and numbers');
            isValid = false;
        } else if (domain.length < 3) {
            showError('tenant_domain', 'Domain must be at least 3 characters');
            isValid = false;
        } else {
            hideError('tenant_domain');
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
        const baseUrl = "{{ env('APP_ENV') == 'local' ? 'lms.test' : env('BASE_URL') }}";
        if (!validateForm()) {
            return;
        }

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;

        const formData = {
            tenant_name: document.getElementById('tenant_name').value.trim(),
            tenant_email: document.getElementById('tenant_email').value.trim(),
            tenant_phone: document.getElementById('tenant_phone').value.trim(),
            tenant_address: document.getElementById('tenant_address').value.trim(),
            tenant_domain: document.getElementById('tenant_domain').value.trim(),
            is_active: document.getElementById('is_active').checked
        };

        createdDomain = formData.tenant_domain +'.'+ baseUrl;

        // Show progress modal
        document.getElementById('progressModal').classList.add('show');

        // Start progress simulation
        simulateProgress();

        // Submit to Laravel backend
        fetch('{{ route('install.createTenant') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(formData)
        })
            .then(response => response.json())
            .then(data => {
                clearInterval(progressInterval);

                // Debug: Log the response
                console.log('Response data:', data);

                if (data.success) {
                    // Store tenant ID for later use
                    tenantId = data.data.uuid;
                    console.log('Tenant ID stored:', tenantId);

                    console.log(data.data)
                    // Complete all steps
                    completeAllSteps();

                    setTimeout(() => {
                        document.getElementById('progressModal').classList.remove('show');

                        // Show success modal
                        document.getElementById('success_name').textContent = formData.tenant_name;
                        document.getElementById('success_subdomain').textContent = createdDomain;
                        document.getElementById('success_email').textContent = formData.tenant_email;
                        document.getElementById('successModal').classList.add('show');
                    }, 1000);
                } else {
                    document.getElementById('progressModal').classList.remove('show');

                    if (data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            const fieldName = field.replace('tenant_', '');
                            showError('tenant_' + fieldName, data.errors[field][0]);
                        });
                    } else {
                        alert('Error: ' + (data.message || 'Failed to create academy'));
                    }
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                clearInterval(progressInterval);
                document.getElementById('progressModal').classList.remove('show');
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                submitBtn.disabled = false;
            });
    }

    function simulateProgress() {
        let progress = 0;
        let currentStep = 1;

        updateProgress(0, 1);

        progressInterval = setInterval(() => {
            if (progress < 95) {
                // Increment progress based on current step
                if (currentStep === 1 && progress < 20) {
                    progress += 2;
                } else if (currentStep === 2 && progress < 40) {
                    progress += 1.5;
                } else if (currentStep === 3 && progress < 65) {
                    progress += 1;
                } else if (currentStep === 4 && progress < 85) {
                    progress += 1;
                } else if (currentStep === 5 && progress < 95) {
                    progress += 0.5;
                }

                // Update current step based on progress
                if (progress >= 20 && currentStep === 1) {
                    completeStep(1);
                    currentStep = 2;
                    activateStep(2);
                } else if (progress >= 40 && currentStep === 2) {
                    completeStep(2);
                    currentStep = 3;
                    activateStep(3);
                } else if (progress >= 65 && currentStep === 3) {
                    completeStep(3);
                    currentStep = 4;
                    activateStep(4);
                } else if (progress >= 85 && currentStep === 4) {
                    completeStep(4);
                    currentStep = 5;
                    activateStep(5);
                }

                updateProgress(progress, currentStep);
            }
        }, 100);
    }

    function updateProgress(percentage, step) {
        document.getElementById('progressBar').style.width = percentage + '%';
        document.getElementById('progressPercentage').textContent = Math.round(percentage) + '%';
    }

    function activateStep(stepNumber) {
        const step = document.getElementById('step' + stepNumber);
        step.classList.add('active');
        document.getElementById('spinner' + stepNumber).style.display = 'block';
    }

    function completeStep(stepNumber) {
        const step = document.getElementById('step' + stepNumber);
        step.classList.remove('active');
        step.classList.add('completed');
        document.getElementById('spinner' + stepNumber).style.display = 'none';
        document.getElementById('check' + stepNumber).style.display = 'block';
    }

    function completeAllSteps() {
        for (let i = 1; i <= 5; i++) {
            completeStep(i);
        }
        updateProgress(100, 5);
    }

    function createAdminAccount() {
        if (!tenantId) {
            alert('Tenant ID not available');
            return;
        }

        // ✅ Correct way to build route URL with parameter
        const url = `{{ route('install.createAdmin', ['id' => ':id']) }}`.replace(':id', tenantId);
        window.location.href = url;
    }


    function visitAcademy() {
        let url = createdDomain;

        // If it doesn’t already include a protocol, add one
        if (!/^https?:\/\//i.test(url)) {
            url = 'https://' + url; // or 'http://' if on local dev
        }

        window.open(url, '_blank');
    }

    function resetForm() {
        document.getElementById('tenant_name').value = '';
        document.getElementById('tenant_email').value = '';
        document.getElementById('tenant_phone').value = '';
        document.getElementById('tenant_address').value = '';
        document.getElementById('tenant_domain').value = '';
        document.getElementById('is_active').checked = true;
        updateSubdomainPreview();

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = false;

        // Reset progress modal
        document.getElementById('progressBar').style.width = '0%';
        document.getElementById('progressPercentage').textContent = '0%';

        for (let i = 1; i <= 5; i++) {
            const step = document.getElementById('step' + i);
            step.classList.remove('active', 'completed');
            document.getElementById('spinner' + i).style.display = 'none';
            document.getElementById('check' + i).style.display = 'none';
        }
    }

    // Initialize
    updateSubdomainPreview();
</script>
</body>
</html>
