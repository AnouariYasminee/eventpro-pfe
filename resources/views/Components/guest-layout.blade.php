<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EventPro') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-color:#0A0A0F; font-family:'Inter',sans-serif; margin:0;">

    <div style="position:fixed; inset:0; overflow:hidden; pointer-events:none; z-index:0;">
        <div style="position:absolute; top:-160px; left:-160px; width:400px; height:400px;
                    border-radius:50%; opacity:0.15; filter:blur(80px);
                    background:radial-gradient(circle, #7C3AED, transparent);"></div>
        <div style="position:absolute; bottom:-160px; right:-160px; width:400px; height:400px;
                    border-radius:50%; opacity:0.15; filter:blur(80px);
                    background:radial-gradient(circle, #EC4899, transparent);"></div>
    </div>

    <div style="position:relative; z-index:10; min-height:100vh; display:flex;
                flex-direction:column; align-items:center; justify-content:center;
                padding:3rem 1rem;">

        <a href="{{ route('home') }}"
           style="display:flex; flex-direction:column; align-items:center;
                  gap:0.75rem; margin-bottom:2.5rem; text-decoration:none;">
            <div style="width:64px; height:64px; border-radius:16px;
                        display:flex; align-items:center; justify-content:center;
                        font-size:2rem;
                        background:linear-gradient(135deg,#7C3AED,#EC4899,#F97316);
                        box-shadow:0 8px 32px rgba(124,58,237,0.4);">
                🎯
            </div>
            <span style="font-size:1.5rem; font-weight:900; letter-spacing:-0.5px;">
                <span style="background:linear-gradient(135deg,#A855F7,#EC4899,#F97316);
                             -webkit-background-clip:text;
                             -webkit-text-fill-color:transparent;">Event</span><span style="color:white;">Pro</span>
            </span>
        </a>

        <div style="width:100%; max-width:440px; position:relative;">
            <div style="position:absolute; inset:-1px; border-radius:1.25rem;
                        opacity:0.5; filter:blur(3px); z-index:-1;
                        background:linear-gradient(135deg,#7C3AED,#EC4899,#F97316);"></div>
            <div style="background:#111118; border:1px solid rgba(255,255,255,0.08);
                        border-radius:1.25rem; padding:2rem;
                        box-shadow:0 25px 50px rgba(0,0,0,0.5);">
                {{ $slot }}
            </div>
        </div>

        <p style="margin-top:2rem; font-size:0.75rem; color:#4b5563;">
            © {{ date('Y') }} EventPro. All rights reserved.
        </p>
    </div>

</body>
</html>