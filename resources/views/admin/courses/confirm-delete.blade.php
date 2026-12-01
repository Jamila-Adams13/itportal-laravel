<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">Confirm course deletion</h1>
    </x-slot>

    <div class="mx-auto max-w-xl space-y-4 px-4 py-8">
        <p>Delete <strong>{{ $course->name }}</strong>?</p>

        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}">
            @csrf
            @method('DELETE')

            <button type="submit" class="rounded bg-red-700 px-4 py-2 text-white">
                Yes, delete course
            </button>

            <a class="ml-4 underline" href="{{ route('admin.courses.index') }}">
                Cancel
            </a>
        </form>
    </div>
</x-app-layout>
