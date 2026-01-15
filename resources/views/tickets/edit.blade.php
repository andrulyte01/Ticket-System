<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Ticket</h2>
    </x-slot>

    <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="p-6">
        @csrf @method('PUT')

        <label>Title</label>
        <input type="text" name="title" value="{{ $ticket->title }}" class="w-full border p-2">

        <label>Description</label>
        <textarea name="description" class="w-full border p-2">{{ $ticket->description }}</textarea>

        <label>Category</label>
        <select name="category_id" class="w-full border p-2">
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected($cat->id == $ticket->category_id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <button class="mt-4 btn btn-primary">Save</button>
    </form>
</x-app-layout>