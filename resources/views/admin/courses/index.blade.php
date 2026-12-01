<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">Manage Courses</h1>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-4 px-4 py-8">
        <a class="underline" href="{{ route('dashboard') }}">Back to inbox</a>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p role="alert">{{ session('error') }}</p>
        @endif

        <div class="overflow-x-auto rounded-lg bg-white p-4">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th scope="col" class="p-2">Code</th>
                        <th scope="col" class="p-2">Name</th>
                        <th scope="col" class="p-2">Credits</th>
                        <th scope="col" class="p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr class="border-t">
                            <td class="p-2">{{ $course->cde }}</td>
                            <td class="p-2">{{ $course->name }}</td>
                            <td class="p-2">{{ $course->credits }}</td>
                            <td class="p-2">
                                <a class="underline"
                                   href="{{ route('admin.courses.confirm-delete', $course) }}">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-2">No courses yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $courses->links() }}
    </div>
</x-app-layout>
