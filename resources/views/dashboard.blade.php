<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Contact the HOD Inbox</h1>
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-8">
    <nav class="mb-4 flex flex-wrap gap-4" aria-label="Admin tools">
    <a class="underline" href="{{ route('admin.courses.index') }}">Manage Courses</a>

    @if (\Illuminate\Support\Facades\Route::has('admin.staff.index'))
        <a class="underline" href="{{ route('admin.staff.index') }}">Manage Staff</a>
    @endif
    <a class="underline" href="{{ route('home') }}">Public Site</a>
</nav>
        @forelse ($messages as $message)
            <article class="mb-4 rounded-lg bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">{{ $message->subject }}</h2>
                <p>From {{ $message->name }} ({{ $message->email }})</p>
                <p class="text-sm text-gray-600">{{ $message->created_at }}</p>
                <p class="mt-4 whitespace-pre-wrap break-words">{{ $message->message }}</p>
            </article>
        @empty
            <p>No messages yet.</p>
        @endforelse

        {{ $messages->links() }}
    </div>
</x-app-layout>