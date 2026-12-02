<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()-> getLocale()) }}">
    <head>
        <meta charset = "UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield ("title", "Home") | UCC IT Portal</title>
        <link rel="stylesheet" href="{{ asset('css/stylesheet.css') }}">
          @PwaHead
    </head>
    
    <body>
        <header class="site-header">
            <div class= "logo">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
                <h2>Department of Information Technology</h2>
            </div>

            <nav id ="site-nav" class="nav" aria-label="Main">
                <ul>
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('courses.index') }}" @class(['active' => request()->routeIs('courses.*')])>Courses</a></li>
                    <li><a href="{{ route('staff.index') }}" @class(['active'=> request()-> routeIs('staff.*')])>Staff Directory</a></li>
                    <li><a href="{{ route('admissions') }}" @class(['active' => request()->routeIs('admissions')])>Admissions</a></li>
                    <li><a href="{{ route('social') }}" @class(['active' => request()->routeIs('social')])>Social Media</a></li>
                    <li><a href="{{ route('contact.create') }}" @class(['active' => request()->routeIs('contact.*')])>Contact the HOD</a></li>
                    <li><a href="{{ route('dashboard') }}">Admin</a></li>
                </ul>
            </nav>

             @php
        $facebookUrl = config('social.facebook');
        $instagramUrl = config('social.instagram');
        $xUrl = config('social.x');
    @endphp

             <div class="social-icons" aria-label="UCC social media links">
            @if ($facebookUrl)
                <a href="{{ $facebookUrl }}">
                    <img src="{{ asset('images/facebook.png') }}"
                         alt="Open UCC on Facebook" width="30" height="30">
                </a>
            @endif

            @if ($xUrl)
                <a href="{{ $xUrl }}">
                    <img src="{{ asset('images/twitter.png') }}"
                         alt="Open UCC on X" width="30" height="30">
                </a>
            @endif

            @if ($instagramUrl)
                <a href="{{ $instagramUrl }}">
                    <img src="{{ asset('images/instagram.png') }}"
                         alt="Open UCC on Instagram" width="30" height="30">
                </a>
            @endif
            </div>
        </header>

        <main id="main">
            @yield("content")
        </main>

        <footer class="footer">
            <p>&copy; {{ date('Y') }} UCC Department of Information Technology. All rights reserved.</p>
        </footer>
        <a class="email-fab" href="mailto:petermcdon@faculty.uoe.edu.jm">Email HOD</a>
        <script src="{{ asset('js/app.js') }}" defer></script>
        
   
        @RegisterServiceWorkerScript
    </body>
</html>
