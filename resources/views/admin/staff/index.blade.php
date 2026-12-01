<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold">Manage Staff</h1>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-4 px-4 py-8">
        <a class="underline" href="{{ route('dashboard') }}">Back to inbox</a>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <ul class="text-red-700" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('admin.staff.store') }}"
              class="space-y-4 rounded-lg bg-white p-6">
            @csrf
            <h2 class="text-lg font-semibold">Add Staff Member</h2>

            <label class="block">
                Name
                <input class="w-full" name="name" value="{{ old('name') }}"
                       maxlength="255" required>
            </label>

            <label class="block">
                Position
                <input class="w-full" name="position" value="{{ old('position') }}"
                       maxlength="255" required>
            </label>

            <label class="block">
                Phone (optional)
                <input class="w-full" name="phone" type="tel" value="{{ old('phone') }}"
                       maxlength="30">
            </label>

            <label class="block">
                Email
                <input class="w-full" name="email" type="email" value="{{ old('email') }}"
                       maxlength="255" required>
            </label>

            <label class="block">
                Photo path (optional)
                <input class="w-full" name="photo" value="{{ old('photo') }}"
                       maxlength="255">
            </label>

            <button type="submit" class="rounded bg-gray-800 px-4 py-2 text-white">
                Add staff member
            </button>
        </form>

        <div class="overflow-x-auto rounded-lg bg-white p-4">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th scope="col" class="p-2">Name</th>
                        <th scope="col" class="p-2">Position</th>
                        <th scope="col" class="p-2">Email</th>
                        <th scope="col" class="p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($staffMembers as $member)
                        <tr class="border-t">
                            <td class="p-2">{{ $member->name }}</td>
                            <td class="p-2">{{ $member->position }}</td>
                            <td class="p-2">{{ $member->email }}</td>
                            <td class="p-2">
                                <form method="POST"
                                      action="{{ route('admin.staff.destroy', $member) }}"
                                      onsubmit="return confirm('Delete this staff member?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 underline">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-2">No staff members yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $staffMembers->links() }}
    </div>
</x-app-layout>