@extends("layouts.portal")
@section("title", "Staff Directory")
@section("content")
    <div class="staff-directory">
        <h1>Meet Our IT Staff Members</h1>
        
        @forelse ($staff as $member)
            <section class="staff-card">
                <img src="{{ $member->photo_url}}" alt="Photo of {{ $member->name}}">
                
                <p class="name">{{ $member->name }}</p>
                <p>{{ $member->position }}</p>
                
                @if ($member->phone_link)
                    <p>
                        <a href="tel:{{ $member->phone_link }}">{{ $member->phone }}</a>
                    </p>
                @endif
                
                <p>
                    <a href="mailto:{{ $member->email }}">{{ $member->email }}</a>
                </p>
            </section>
        @empty
            <p>No staff members have been added as yet. </p>
        @endforelse
    </div>
@endsection