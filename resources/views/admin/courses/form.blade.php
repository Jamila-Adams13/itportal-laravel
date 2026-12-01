<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">
            {{ $course->exists ? 'Edit Course' : 'Add Course' }}
        </h1>
    </x-slot>

    <div class="mx-auto max-w-xl px-4 py-8">
        @if ($errors->any())
            <ul class="mb-4 text-red-700" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" class="space-y-4 rounded-lg bg-white p-6"
              action="{{ $course->exists
                  ? route('admin.courses.update', $course)
                  : route('admin.courses.store') }}">
            @csrf

            @if ($course->exists)
                @method('PUT')
            @endif

            <label class="block">
                Course code
                <input class="w-full" name="cde" maxlength="10" required
                       value="{{ old('cde', $course->cde) }}">
            </label>

            <label class="block">
                Course name
                <input class="w-full" name="name" maxlength="255" required
                       value="{{ old('name', $course->name) }}">
            </label>

            <label class="block">
                Credits
                <input class="w-full" name="credits" type="number" min="0" max="255"
                       required value="{{ old('credits', $course->credits) }}">
            </label>

            <label class="block">
                Prerequisites (optional)
                <input class="w-full" name="prerequisites" maxlength="255"
                       value="{{ old('prerequisites', $course->prerequisites) }}">
            </label>

            <label class="block">
                Description
                <textarea class="w-full" name="description" rows="5"
                          maxlength="16000" required>{{ old('description', $course->description) }}</textarea>
            </label>

            <button type="submit" class="rounded bg-gray-800 px-4 py-2 text-white">
                Save course
            </button>
            <a class="ml-4 underline" href="{{ route('admin.courses.index') }}">Cancel</a>
        </form>
    </div>
</x-app-layout>