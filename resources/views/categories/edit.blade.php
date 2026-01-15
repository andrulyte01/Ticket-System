<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Category</h2>
    </x-slot>

    <form method="POST" action="{{ route('categories.update', $category) }}" class="p-6">
        @csrf @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ $category->name }}" class="w-full border p-2" required>

        <button class="mt-4 btn btn-primary">Update</button>
    </form>
</x-app-layout>