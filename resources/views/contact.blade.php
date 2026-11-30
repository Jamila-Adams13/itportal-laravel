{{-- Use the shared navigation, footer, and Email HOD button. --}}
@extends ('layouts.portal')

{{-- Set the page title used in the browser tab. --}}
@section ('title', 'Contact HOD')

@section('content')
 <div class="contact">
        <h1>Contact the HOD</h1>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <div>
                <label for="name">Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}" required>
                @error('name')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}" required>
                @error('email')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject"
                       value="{{ old('subject') }}" required>
                @error('subject')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
                @error('message')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Send message</button>
        </form>
    </div>
@endsection

