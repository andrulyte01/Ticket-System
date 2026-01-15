<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Categories</h2>
    </x-slot>

    <div class="py-6">
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Add Category</a>

        <table class="table-auto w-full mt-4 border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2">ID</th>
                    <th class="p-2">Name</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $cat)
                    <tr class="border-b">
                        <td class="p-2">{{ $cat->id }}</td>
                        <td class="p-2">{{ $cat->name }}</td>
                        <td class="p-2">
                            <a href="{{ route('categories.edit', $cat) }}" class="text-green-600">Edit</a>
                            |
                            <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>