<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Category</h2>
    </x-slot>

    <form method="POST" action="{{ route('categories.store') }}" class="p-6">
        @csrf

        <label>Name</label>
        <input type="text" name="name" class="w-full border p-2" required>

        <button class="mt-4 btn btn-primary">Save</button>
    </form>
</x-app-layout>