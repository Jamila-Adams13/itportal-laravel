<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()-> getLocale()) }}">
    <head>
        <meta charset = "UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield ("title", "Home") | UCC IT Portal</title>
        <link rel="stylesheet" href="{{ asset('css/stylesheet.css') }}">
    </head>
    <body>
        <header class="site-header">
            <div class= "logo">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
                <h2>Department of Information Technology</h2>
            </div>
            
            <nav id ="site-nav" class="nav" aria-label="Main">
                <ul>
                    <li>
                         <a href="{{ route("home") }}" @class(["active" => request()->routeIs("home")])>Home</a>
                    </li>
                    <li><a href="{{ route('courses.index') }}"
                           @class(['active' => request()->routeIs('courses.*')])>Courses</a></li>
                    <li><a href="{{ route('staff.index') }}"
                           @class(['active' => request()->routeIs('staff.*')])>Staff Directory</a></li>
                    <li><a href="{{ route('admission') }}"
                           @class(['active' => request()->routeIs('admission')])>Admissions</a></li>
                    <li><a href="{{ route('social') }}" 
                          @class(['active' => request()->routeIs('social')])>Social Media</a></li>
                </ul>
            </nav>
        </header>
        
        <main id="main">
            @yield("content")
        </main>
        
        <footer class="footer">
            <p>&copy; {{ date('Y') }} UCC Department of Information Technology. All rights reserved.</p>
        </footer>
        <a class="email-fab" href="mailto:hod@example.test">Email HOD</a>
        <script src="{{ asset('js/app.js') }}" defer></script>
    </body>
</html>
