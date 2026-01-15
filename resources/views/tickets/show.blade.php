<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Ticket #{{ $ticket->id }}</h2>
    </x-slot>

    <div class="p-6">
        <h3 class="text-lg font-bold">{{ $ticket->title }}</h3>
        <p>{{ $ticket->description }}</p>
        <p><strong>Category:</strong> {{ $ticket->category->name }}</p>
        <p><strong>Status:</strong> {{ $ticket->status }}</p>

        @if(in_array(auth()->user()->role, ['support','admin']))
            <form method="POST" action="{{ route('tickets.updateStatus', $ticket) }}" class="mt-4">
                @csrf @method('PATCH')
                <select name="status" class="border p-2">
                    <option value="new">New</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                    <option value="closed">Closed</option>
                </select>
                <button class="btn btn-primary">Update Status</button>
            </form>
        @endif

        <hr class="my-6">

        <h3 class="font-bold">Comments</h3>

        @foreach ($ticket->comments as $comment)
            <div class="border p-2 my-2">
                <strong>{{ $comment->user->name }}:</strong>
                <p>{{ $comment->comment }}</p>
            </div>
        @endforeach

        @if(in_array(auth()->user()->role, ['support','admin']))
            <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" class="mt-4">
                @csrf
                <textarea name="comment" class="w-full border p-2" required></textarea>
                <button class="btn btn-primary mt-2">Add Comment</button>
            </form>
        @endif
    </div>
</x-app-layout>