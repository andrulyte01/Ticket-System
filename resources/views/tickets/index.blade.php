<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tickets</h2>
    </x-slot>

    <div class="py-6">

        <a href="{{ route('tickets.create') }}"
           class="px-4 py-2 bg-blue-600 text-gray-100 rounded shadow hover:bg-blue-700 transition">
            Create Ticket
        </a>

        @php
            $colors = [
                'new' => 'bg-red-100 text-red-800 border-red-300',
                'in_progress' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                'resolved' => 'bg-green-100 text-green-800 border-green-300',
                'closed' => 'bg-gray-200 text-gray-900 border-gray-400',
            ];
        @endphp

        <table class="w-full mt-6 border border-gray-300 rounded-lg shadow-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-700 border-b border-gray-300">
                    <th class="p-3 text-left font-semibold">ID</th>
                    <th class="p-3 text-left font-semibold">Title</th>
                    <th class="p-3 text-left font-semibold">Category</th>
                    <th class="p-3 text-left font-semibold">Status</th>
                    <th class="p-3 text-left font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white">
                @foreach ($tickets as $ticket)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3">{{ $ticket->id }}</td>
                        <td class="p-3">{{ $ticket->title }}</td>
                        <td class="p-3">{{ $ticket->category->name }}</td>

                        <td class="p-3">
                            @php
                                // Tikroji DB reikšmė (new, in_progress, resolved)
                                $rawStatus = $ticket->getRawOriginal('status');
                            @endphp

                            <span class="px-2 py-1 rounded text-sm font-semibold shadow-sm border
                                {{ $colors[$rawStatus] ?? 'bg-gray-700 text-white' }}">
                                {{ ucfirst(str_replace('_', ' ', $rawStatus)) }}
                            </span>
                        </td>

                        <td class="p-3 space-x-2">
                            <a href="{{ route('tickets.show', $ticket) }}"
                               class="text-blue-600 font-medium hover:underline">
                                View
                            </a>

                            @if(auth()->id() === $ticket->user_id || auth()->user()->role === 'admin')
                                <a href="{{ route('tickets.edit', $ticket) }}"
                                   class="text-green-600 font-medium hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('tickets.destroy', $ticket) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 font-medium hover:underline">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>