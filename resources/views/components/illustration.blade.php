<svg viewBox="0 0 720 840" preserveAspectRatio="none" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="sky" x1="0" y1="0" x2="1" y2="1">
            <stop stop-color="#1635bd"/><stop offset=".48" stop-color="#2859f5"/><stop offset="1" stop-color="#071c92"/>
        </linearGradient>
        <radialGradient id="glow">
            <stop stop-color="#72eaff" stop-opacity=".82"/><stop offset="1" stop-color="#4b9fff" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="left" x2="1" y2=".3">
            <stop stop-color="#8cddff"/><stop offset=".08" stop-color="#5eacff"/><stop offset=".98" stop-color="#2e67fa"/><stop offset="1" stop-color="#92dbff"/>
        </linearGradient>
        <linearGradient id="right" x1=".5" x2=".9" y2=".9">
            <stop stop-color="#2952ef"/><stop offset=".75" stop-color="#1027bc"/><stop offset="1" stop-color="#061376"/>
        </linearGradient>
        <linearGradient id="cap" x2=".85" y2=".7">
            <stop stop-color="white"/><stop offset="1" stop-color="#91e4ff"/>
        </linearGradient>
        <linearGradient id="shade" x2="0" y2="1">
            <stop stop-color="#000b86" stop-opacity="0"/><stop offset="1" stop-color="#081284" stop-opacity=".8"/>
        </linearGradient>
        <pattern id="grid" width="132" height="72" patternUnits="userSpaceOnUse">
            <path d="M0 0 132 72M0 72 132 0" stroke="white" stroke-opacity=".18"/>
            <circle cx="66" cy="36" r="1.7" fill="#ace9ff"/>
        </pattern>
    </defs>
    <path fill="url(#sky)" d="M0 0h720v840H0z"/>
    <ellipse fill="url(#glow)" cx="225" cy="550" rx="540" ry="390"/>
    <path fill="url(#grid)" d="M0 0h720v840H0z"/>
    @foreach ([104, 204, 313, 460, 565] as $i => $height)
        <g transform="translate({{ 78 + $i * 143 }}, {{ 735 - $height - 14 * $i }})">
            <path fill="url(#left)" d="M-66 0 0 36V750L-66 714Z"/>
            <path fill="url(#right)" d="M66 0 0 36V750L66 714Z"/>
            <path fill="url(#shade)" d="M-66 0 0 36 66 0V{{ $height+188 }}L0 {{ $height+224 }} -66 {{ $height+188 }}Z"/>
            <path fill="url(#cap)" stroke="#e2faff" stroke-width="2" d="M-66 0 0 -36 66 0 0 36Z"/>
            <path stroke="#cff8ff" d="M0 36v80"/>
        </g>
    @endforeach
</svg>
