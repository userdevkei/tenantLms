<html>
<head>
    <title>{{ $pageTitle ?? '' }}{{ !empty($generalSettings['site_name']) ? (' | '.$generalSettings['site_name']) : '' }}</title>

    <!-- General CSS File -->
    <link href="/assets/default/css/font.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/default/css/app.css">
</head>
<body class="play-iframe-page">

@if(!empty($iframe))
    {!! $iframe !!}
@elseif(!empty($scormPath) && !empty($launchFile))
    <iframe
        src="{{ rtrim($scormPath, '/') . '/' . ltrim($launchFile, '/') }}"
        frameborder="0"
        allowfullscreen
        class="interactive-file-iframe"
        width="100%"
        height="600px"
    ></iframe>
@else
    <p style="color: red;">SCORM file path is missing or incorrect.</p>
@endif

<script>
    console.log("SCORM Debug:");
    console.log("scormPath: '{{ $scormPath ?? 'undefined' }}'");
    console.log("launchFile: '{{ $launchFile ?? 'undefined' }}'");
</script>

</body>
</html>
