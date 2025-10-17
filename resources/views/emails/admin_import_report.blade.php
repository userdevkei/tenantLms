{{----}}
{{--<!DOCTYPE html>--}}
{{--<html>--}}
{{--<head>--}}
{{--    <meta charset="UTF-8">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1.0">--}}
{{--    <title>Student Import Report</title>--}}
{{--    <style>--}}
{{--        body {--}}
{{--            font-family: Arial, sans-serif;--}}
{{--            line-height: 1.6;--}}
{{--            color: #333;--}}
{{--            max-width: 800px;--}}
{{--            margin: 0 auto;--}}
{{--            padding: 20px;--}}
{{--        }--}}
{{--        .container {--}}
{{--            background-color: #f9f9f9;--}}
{{--            border-radius: 8px;--}}
{{--            padding: 30px;--}}
{{--            box-shadow: 0 2px 4px rgba(0,0,0,0.1);--}}
{{--        }--}}
{{--        .header {--}}
{{--            background-color: #2196F3;--}}
{{--            color: white;--}}
{{--            padding: 20px;--}}
{{--            border-radius: 8px 8px 0 0;--}}
{{--            margin: -30px -30px 20px -30px;--}}
{{--            text-align: center;--}}
{{--        }--}}
{{--        .summary {--}}
{{--            background-color: #fff;--}}
{{--            padding: 20px;--}}
{{--            border-radius: 8px;--}}
{{--            margin: 20px 0;--}}
{{--            border-left: 4px solid #2196F3;--}}
{{--        }--}}
{{--        .summary-item {--}}
{{--            display: flex;--}}
{{--            justify-content: space-between;--}}
{{--            padding: 10px 0;--}}
{{--            border-bottom: 1px solid #eee;--}}
{{--        }--}}
{{--        .summary-item:last-child {--}}
{{--            border-bottom: none;--}}
{{--        }--}}
{{--        .summary-label {--}}
{{--            font-weight: bold;--}}
{{--            color: #555;--}}
{{--        }--}}
{{--        .summary-value {--}}
{{--            color: #2196F3;--}}
{{--            font-size: 18px;--}}
{{--            font-weight: bold;--}}
{{--        }--}}
{{--        .success-badge {--}}
{{--            color: #4CAF50;--}}
{{--        }--}}
{{--        .error-badge {--}}
{{--            color: #f44336;--}}
{{--        }--}}
{{--        .error-section {--}}
{{--            background-color: #fff;--}}
{{--            padding: 20px;--}}
{{--            border-radius: 8px;--}}
{{--            margin: 20px 0;--}}
{{--        }--}}
{{--        .error-section h3 {--}}
{{--            color: #f44336;--}}
{{--            margin-top: 0;--}}
{{--        }--}}
{{--        .error-category {--}}
{{--            margin: 15px 0;--}}
{{--            padding: 15px;--}}
{{--            background-color: #ffebee;--}}
{{--            border-left: 4px solid #f44336;--}}
{{--            border-radius: 4px;--}}
{{--        }--}}
{{--        .error-category h4 {--}}
{{--            margin-top: 0;--}}
{{--            color: #c62828;--}}
{{--        }--}}
{{--        .error-list {--}}
{{--            list-style: none;--}}
{{--            padding: 0;--}}
{{--        }--}}
{{--        .error-item {--}}
{{--            padding: 8px 0;--}}
{{--            border-bottom: 1px solid #ffcdd2;--}}
{{--        }--}}
{{--        .error-item:last-child {--}}
{{--            border-bottom: none;--}}
{{--        }--}}
{{--        .error-row {--}}
{{--            font-weight: bold;--}}
{{--            color: #d32f2f;--}}
{{--        }--}}
{{--        .no-errors {--}}
{{--            color: #4CAF50;--}}
{{--            padding: 20px;--}}
{{--            text-align: center;--}}
{{--            font-size: 18px;--}}
{{--        }--}}
{{--        .footer {--}}
{{--            margin-top: 30px;--}}
{{--            padding-top: 20px;--}}
{{--            border-top: 1px solid #ddd;--}}
{{--            font-size: 12px;--}}
{{--            color: #666;--}}
{{--            text-align: center;--}}
{{--        }--}}
{{--    </style>--}}
{{--</head>--}}
{{--<body>--}}
{{--<div class="container">--}}
{{--    <div class="header">--}}
{{--        <h4> Student Import Report</h4>--}}
{{--    </div>--}}

{{--    <p>{{ $summaryMessage }}</p>--}}

{{--    <div class="summary">--}}
{{--        <h6 style="margin-top: 0;">Import Summary</h6>--}}
{{--        <div class="summary-item">--}}
{{--            <span class="summary-label">Total Successfully Imported:</span>--}}
{{--            <span class="summary-value success-badge">{{ $report['total_successful'] }}</span>--}}
{{--        </div>--}}
{{--        <div class="summary-item">--}}
{{--            <span class="summary-label">Total Errors:</span>--}}
{{--            <span class="summary-value error-badge">{{ $report['total_errors'] }}</span>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    @if($report['total_errors'] > 0)--}}
{{--        <div class="error-section">--}}
{{--            <h5>📋 Error Details</h5>--}}

{{--            @if(count($report['errors_breakdown']['missing_required_fields']) > 0)--}}
{{--                <div class="error-category">--}}
{{--                    <h4>❌ Missing Required Fields ({{ count($report['errors_breakdown']['missing_required_fields']) }})</h4>--}}
{{--                    <ul class="error-list">--}}
{{--                        @foreach($report['errors_breakdown']['missing_required_fields'] as $error)--}}
{{--                            <li class="error-item">--}}
{{--                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}--}}
{{--                            </li>--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            @if(count($report['errors_breakdown']['duplicate_in_file']) > 0)--}}
{{--                <div class="error-category">--}}
{{--                    <h4>🔄 Duplicate Emails in File ({{ count($report['errors_breakdown']['duplicate_in_file']) }})</h4>--}}
{{--                    <ul class="error-list">--}}
{{--                        @foreach($report['errors_breakdown']['duplicate_in_file'] as $error)--}}
{{--                            <li class="error-item">--}}
{{--                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}--}}
{{--                            </li>--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            @if(count($report['errors_breakdown']['invalid_email']) > 0)--}}
{{--                <div class="error-category">--}}
{{--                    <h4>✉️ Invalid Email Format ({{ count($report['errors_breakdown']['invalid_email']) }})</h4>--}}
{{--                    <ul class="error-list">--}}
{{--                        @foreach($report['errors_breakdown']['invalid_email'] as $error)--}}
{{--                            <li class="error-item">--}}
{{--                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}--}}
{{--                            </li>--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            @if(count($report['errors_breakdown']['invalid_referral_code']) > 0)--}}
{{--                <div class="error-category">--}}
{{--                    <h4>🔗 Invalid Referral Codes ({{ count($report['errors_breakdown']['invalid_referral_code']) }})</h4>--}}
{{--                    <ul class="error-list">--}}
{{--                        @foreach($report['errors_breakdown']['invalid_referral_code'] as $error)--}}
{{--                            <li class="error-item">--}}
{{--                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}--}}
{{--                            </li>--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            @if(count($report['errors_breakdown']['other_errors']) > 0)--}}
{{--                <div class="error-category">--}}
{{--                    <h4>⚠️ Other Errors ({{ count($report['errors_breakdown']['other_errors']) }})</h4>--}}
{{--                    <ul class="error-list">--}}
{{--                        @foreach($report['errors_breakdown']['other_errors'] as $error)--}}
{{--                            <li class="error-item">--}}
{{--                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}--}}
{{--                            </li>--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    @else--}}
{{--        <div class="no-errors">--}}
{{--            ✅ No errors encountered during import. All records were processed successfully!--}}
{{--        </div>--}}
{{--    @endif--}}

{{--    <p style="margin-top: 30px;">This is an automated report generated after the student bulk import process.</p>--}}

{{--    <div class="footer">--}}
{{--        <p>Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>--}}
{{--        <p>This is an automated message. Please do not reply to this email.</p>--}}
{{--    </div>--}}
{{--</div>--}}
{{--</body>--}}
{{--</html>--}}
{{----}}

    <!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Import Report</title>
    <style>
        {!! !empty(getCustomCssAndJs('css')) ? getCustomCssAndJs('css') : '' !!}

        {!! getThemeFontsSettings() !!}

        {!! getThemeColorsSettings() !!}

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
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
        .header h4 {
            color: var(--primary-btn-color) !important;
            margin: 0;
        }
        .summary {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid var(--primary) !important;
        }
        .summary h6 {
            color: var(--primary) !important;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .summary-item:last-child {
            border-bottom: none;
        }
        .summary-label {
            font-weight: bold;
            color: #555;
        }
        .summary-value {
            color: var(--primary) !important;
            font-size: 18px;
            font-weight: bold;
        }
        .success-badge {
            color: var(--secondary) !important;
        }
        .error-badge {
            color: #f44336;
        }
        .error-section {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .error-section h5 {
            color: #f44336;
            margin-top: 0;
        }
        .error-category {
            margin: 15px 0;
            padding: 15px;
            background-color: #ffebee;
            border-left: 4px solid #f44336;
            border-radius: 4px;
        }
        .error-category h4 {
            margin-top: 0;
            color: #c62828;
        }
        .error-list {
            list-style: none;
            padding: 0;
        }
        .error-item {
            padding: 8px 0;
            border-bottom: 1px solid #ffcdd2;
        }
        .error-item:last-child {
            border-bottom: none;
        }
        .error-row {
            font-weight: bold;
            color: #d32f2f;
        }
        .no-errors {
            color: var(--secondary) !important;
            padding: 20px;
            text-align: center;
            font-size: 18px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
        .header img {
            max-height: 90px;
            width: auto;
            margin-bottom: 10px;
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
        <h3>{{ $generalSettings['site_name'] }}</h3>
        <h4> Student Import Report</h4>
    </div>

    <p>Dear <b>{{ $userName }}</b>, </p>
    <p>Your import has been completed. Please find below import summary.</p>

    <p>{{ $summaryMessage }}</p>

    <div class="summary">
        <h6 style="margin-top: 0;">Import Summary</h6>
        <div class="summary-item">
            <span class="summary-label">Total Successfully Imported:</span>
            <span class="summary-value success-badge">{{ $report['total_successful'] }}</span>
        </div>
        <div class="summary-item">
            <span class="summary-label">Total Errors:</span>
            <span class="summary-value error-badge">{{ $report['total_errors'] }}</span>
        </div>
    </div>

    @if($report['total_errors'] > 0)
        <div class="error-section">
            <h5>📋 Error Details</h5>

            @if(count($report['errors_breakdown']['missing_required_fields']) > 0)
                <div class="error-category">
                    <h4>❌ Missing Required Fields ({{ count($report['errors_breakdown']['missing_required_fields']) }})</h4>
                    <ul class="error-list">
                        @foreach($report['errors_breakdown']['missing_required_fields'] as $error)
                            <li class="error-item">
                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(count($report['errors_breakdown']['duplicate_in_file']) > 0)
                <div class="error-category">
                    <h4>🔄 Duplicate Emails in File ({{ count($report['errors_breakdown']['duplicate_in_file']) }})</h4>
                    <ul class="error-list">
                        @foreach($report['errors_breakdown']['duplicate_in_file'] as $error)
                            <li class="error-item">
                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(count($report['errors_breakdown']['invalid_email']) > 0)
                <div class="error-category">
                    <h4>✉️ Invalid Email Format ({{ count($report['errors_breakdown']['invalid_email']) }})</h4>
                    <ul class="error-list">
                        @foreach($report['errors_breakdown']['invalid_email'] as $error)
                            <li class="error-item">
                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(count($report['errors_breakdown']['invalid_referral_code']) > 0)
                <div class="error-category">
                    <h4>🔗 Invalid Referral Codes ({{ count($report['errors_breakdown']['invalid_referral_code']) }})</h4>
                    <ul class="error-list">
                        @foreach($report['errors_breakdown']['invalid_referral_code'] as $error)
                            <li class="error-item">
                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(count($report['errors_breakdown']['other_errors']) > 0)
                <div class="error-category">
                    <h4>⚠️ Other Errors ({{ count($report['errors_breakdown']['other_errors']) }})</h4>
                    <ul class="error-list">
                        @foreach($report['errors_breakdown']['other_errors'] as $error)
                            <li class="error-item">
                                <span class="error-row">Row {{ $error['row'] }}:</span> {{ $error['errors'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @else
        <div class="no-errors">
            ✅ No errors encountered during import. All records were processed successfully!
        </div>
    @endif

    <p style="margin-top: 30px;">This is an automated report generated after the student bulk import process.</p>

    <div class="footer">
        <p>Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
        <p>This is an automated message. Please do not reply to this email.</p>
    </div>
</div>
</body>
</html>
