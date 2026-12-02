@extends("layouts.portal")
@section("title", "Home")
@section("content")

<section class="hero">
    <img src="{{ asset('images/banner.jpg') }}" 
         alt="IT Banner" width="1400" height="700">
    
    <h1>Welcome to the Department of Technology at the University of the Commonwealth Caribbean</h1>
    <p>We assist students in developing the knowledge and practical skills necessary 
        for a successful career in technology.
    </p>
</section>

<section class="courses-staff">
    <div class="card">
        <h2>Courses Offered</h2>
        <img src="{{ asset('images/courses.jpg') }}" alt="Courses">
        <p>
            Our courses are designed to cultivate well-rounded individuals across various
            areas within the technology sector. Through our guidance and hands-on learning platforms, 
            we enhance their confidence and problem-solving abilities, effectively preparing them 
            for the workforce.
        </p>
        <br>
        
        <a class="btn" href="{{ route('courses.index') }}">View Courses</a>
    </div>
    
    <div class="card">
        <h2>Faculty and Staff</h2>
        <img src="{{ asset('images/staff.jpg') }}" alt="Staff">
        <p>Meet the people who will help you through your learning journey</p>
        <br>
        <a class="btn" href="{{ route('staff.index') }}">Meet the Staff</a>        
    </div>
</section>

@endsection