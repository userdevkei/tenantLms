<p>Hello,</p>

@if(count($downloadLinks) === 1)
    <p>Your student export is ready. Click the link below to download:</p>
    <p><a href="{{ $downloadLinks[0] }}">{{ $downloadLinks[0] }}</a></p>
@else
    <p>Your student export is ready. Click the links below to download each file:</p>
    <ul>
        @foreach ($downloadLinks as $link)
            <li><a href="{{ $link }}">{{ $link }}</a></li>
        @endforeach
    </ul>
@endif

<p>Thank you,<br>Your App Team</p>
