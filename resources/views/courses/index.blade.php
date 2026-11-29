@extends("layouts.portal")
@section("title", "Courses")
@section("content")

<h1>Courses</h1> 

<div class="table">
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Credits</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $course)            
                <tr>
                    <td>{{ $course->cde }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->credits }}</td>
                    <td><a href="{{ route('courses.show', $course) }}">View details</a></td>
                </tr>
            @empty
                <tr><td colspan="4">No courses available yet.</td></tr>
            @endforelse 
        </tbody>
    </table>
</div>

@endsection                   

