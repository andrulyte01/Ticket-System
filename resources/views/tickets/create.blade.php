<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create Ticket</h2>
    </x-slot>

    <form method="POST" action="{{ route('tickets.store') }}" class="p-6">
        @csrf

        <label>Title</label>
        <input type="text" name="title" class="w-full border p-2" required>

        <label>Description</label>
        <textarea name="description" class="w-full border p-2" required></textarea>

        <label>Category</label>
        <select name="category_id" class="w-full border p-2" required>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>

        <button class="mt-4 btn btn-primary">Save</button>
    </form>
</x-app-layout>