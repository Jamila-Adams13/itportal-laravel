@extends('layouts.portal')
@section('title', $course->cde)
@section('content')

    <h1>{{ $course->cde }} &ndash; {{ $course->name }}</h1>
    <section class="container-narrow">
        <div class="undergrad-cardS">
            <table>
                <thead>
                    <tr>
                        <th>Course Code</th> 
                        <th>Course Name</th>
                        <th>Credits</th>
                        <th>Prerequisites</th>
                        <th>Description</th>                    
                    </tr>                    
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $course->cde }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->credits }}</td>
                        <td>{{ $course->prerequisites ?: 'None' }}</td>
                        <td>{!! nl2br(e($course->description)) !!}</td>                    
                    </tr>   
                </tbody>
            </table>
            <br>
            
            <p class="apply"><a href="{{ route('courses.index') }}">Back to courses</a></p>
        </div>
    </section>
@endsection